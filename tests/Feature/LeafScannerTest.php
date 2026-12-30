<?php

namespace Tests\Feature;

use App\Models\AiDiagnosis;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LeafScannerTest extends TestCase
{
    private const ANSWER = [
        'status' => 'diseased', 'certainty' => 'high', 'part' => 'leaf', 'crop_en' => 'Potato', 'crop_bn' => 'আলু',
        'disease_en' => 'Early blight (Alternaria solani)', 'disease_bn' => 'আলুর আগাম ধসা', 'cause' => 'fungus',
        'symptoms' => 'বাদামি গোল দাগ', 'organic' => 'আক্রান্ত পাতা তুলে ফেলুন', 'chemical' => 'ম্যানকোজেব', 'alternatives' => ['নাবি ধসা'],
    ];

    private const CNN = [
        'detected_crop' => 'Tomato', 'detected_crop_bn' => 'টমেটো', 'cause' => 'fungus', 'crop_was_given' => false, 'disease_name_en' => 'Tomato Early Blight', 'disease_name_bn' => 'টমেটোর আগাম ধসা রোগ',
        'confidence' => 84, 'is_uncertain' => false, 'is_healthy' => false, 'symptoms' => 's', 'symptoms_bn' => 'বাংলা লক্ষণ', 'treatment_organic' => 'o', 'treatment_organic_bn' => 'জৈব', 'treatment_chemical' => 'c', 'treatment_chemical_bn' => 'রাসায়নিক',
        'top_predictions' => [['name_en' => 'Tomato Early Blight', 'name_bn' => 'টমেটোর আগাম ধসা রোগ', 'confidence' => 83.8]],
    ];

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        config(['services.gemini.key' => 'test-key', 'services.ai_service.url' => 'http://cnn.test']);
    }

    private function gemini(array $answer): array
    {
        return ['status' => 'completed', 'steps' => [['type' => 'thought'], ['type' => 'model_output', 'content' => [['type' => 'text', 'text' => json_encode($answer)]]]]];
    }

    private function scan(string $crop = 'auto')
    {
        $image = imagecreatetruecolor(1600, 900);
        ob_start();
        imagejpeg($image);

        return $this->from('/ai-scanner')->post('/ai-scanner', ['crop_type' => $crop, 'leaf_image' => UploadedFile::fake()->createWithContent('leaf.jpg', ob_get_clean())]);
    }

    public function test_online_model_answers_and_the_cnn_is_shown_beside_it(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response($this->gemini(self::ANSWER)), 'cnn.test/*' => Http::response(self::CNN)]);

        $this->followingRedirects()->scan('potato')->assertOk()->assertSee('আলুর আগাম ধসা')->assertSee('নাবি ধসা')->assertSee('টমেটোর আগাম ধসা রোগ');

        $this->assertDatabaseHas('ai_diagnoses', ['engine' => 'online', 'certainty' => 'high', 'crop_type' => 'আলু']);
        Http::assertSent(function (Request $r) {
            if (!str_contains($r->url(), 'googleapis')) {
                return false;
            }
            $size = getimagesizefromstring(base64_decode($r['input'][0]['data']));

            return $r->hasHeader('x-goog-api-key', 'test-key') && $r['store'] === false && $size[0] === 1280 && str_contains($r['input'][1]['text'], 'potato');
        });
        Http::assertSent(fn (Request $r) => str_contains($r->url(), 'cnn.test'));
    }

    public function test_busy_online_model_hands_over_to_the_second_one(): void
    {
        config(['services.gemini.models' => ['first', 'second']]);
        Http::fake([
            'generativelanguage.googleapis.com/*' => fn (Request $r) => $r['model'] === 'first' ? Http::response([], 429) : Http::response($this->gemini(self::ANSWER)),
            'cnn.test/*' => Http::response(self::CNN),
        ]);

        $this->scan();
        $this->assertSame('online', AiDiagnosis::sole()->engine);
    }

    public function test_model_over_its_daily_limit_is_not_asked_again(): void
    {
        config(['services.gemini.models' => ['first', 'second']]);
        Http::fake([
            'generativelanguage.googleapis.com/*' => fn (Request $r) => $r['model'] === 'first'
                ? Http::response(['error' => ['message' => 'limit: 20 requests per day']], 429) : Http::response($this->gemini(self::ANSWER)),
            'cnn.test/*' => Http::response(self::CNN),
        ]);

        $this->scan();
        $this->scan();
        $this->assertCount(1, Http::recorded(fn (Request $r) => ($r->data()['model'] ?? null) === 'first'));
        $this->assertSame(2, AiDiagnosis::where('engine', 'online')->count());
    }

    public function test_wrong_key_is_not_tried_on_the_second_model(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([], 401), 'cnn.test/*' => Http::response(self::CNN)]);

        $this->scan();
        Http::assertSentCount(2); // one online attempt, one CNN
    }

    public function test_cnn_answers_alone_when_the_online_model_cannot(): void
    {
        $bad = self::ANSWER;
        unset($bad['disease_bn']);

        foreach ([Http::response([], 429), Http::response(['error' => ['message' => 'bad key']], 401), Http::response($this->gemini($bad)), Http::response(['status' => 'incomplete']), fn () => throw new ConnectionException('offline')] as $failure) {
            AiDiagnosis::query()->delete();
            Http::swap(new \Illuminate\Http\Client\Factory());
            Http::fake(['generativelanguage.googleapis.com/*' => $failure, 'cnn.test/*' => Http::response(self::CNN)]);

            Cache::flush();
            $this->scan()->assertSessionHas('success')->assertSessionHas('scanMeta', fn ($meta) => $meta['online_busy']);
            $this->assertSame('cnn', AiDiagnosis::sole()->engine);
            $this->assertSame('বাংলা লক্ষণ', AiDiagnosis::sole()->symptoms);
        }
    }

    public function test_without_a_key_nothing_is_sent_online(): void
    {
        config(['services.gemini.key' => null]);
        Http::fake(['cnn.test/*' => Http::response(self::CNN)]);

        $this->scan();
        $this->assertSame('cnn', AiDiagnosis::sole()->engine);
        Http::assertNotSent(fn (Request $r) => str_contains($r->url(), 'googleapis'));
    }

    public function test_photo_without_a_plant_is_refused_and_not_saved(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response($this->gemini(['status' => 'not_plant'] + self::ANSWER)), 'cnn.test/*' => Http::response(self::CNN)]);

        $this->scan()->assertRedirect('/ai-scanner')->assertSessionHas('error');
        $this->assertSame(0, AiDiagnosis::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_crop_found_online_narrows_the_cnn(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response($this->gemini(['crop_en' => 'Eggplant (Brinjal)'] + self::ANSWER)), 'cnn.test/*' => Http::response(self::CNN)]);

        $this->scan();
        Http::assertSent(fn (Request $r) => str_contains($r->url(), 'cnn.test') && collect($r->data())->contains(fn ($p) => $p['name'] === 'crop_hint' && $p['contents'] === 'brinjal'));
    }

    public function test_cnn_is_not_asked_about_a_crop_it_does_not_know(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response($this->gemini(['crop_en' => 'Lemon'] + self::ANSWER)), 'cnn.test/*' => Http::response(self::CNN)]);

        $this->scan()->assertSessionHas('success');
        Http::assertNotSent(fn (Request $r) => str_contains($r->url(), 'cnn.test'));
    }

    public function test_both_models_down_gives_a_clear_message(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([], 500), 'cnn.test/*' => Http::response([], 503)]);

        $this->scan()->assertRedirect('/ai-scanner')->assertSessionHas('error');
        $this->assertSame(0, AiDiagnosis::count());
    }
}
