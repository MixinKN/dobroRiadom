<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Category;
use App\Models\Event;
use App\Models\EventPhoto;
use App\Models\EventQrCode;
use App\Models\EventRegistration;
use App\Models\HourAdjustment;
use App\Models\News;
use App\Models\User;
use App\Models\Volunteer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        DB::transaction(function (): void {
            User::factory()->admin()->create(['name' => 'Анна Орлова', 'email' => 'admin@example.test']);
            $coordinator = User::factory()->coordinator()->create(['name' => 'Мария Ковалёва', 'email' => 'coordinator@example.test']);
            $user = User::factory()->create(['name' => 'Иван Соколов', 'email' => 'volunteer@example.test']);
            $volunteer = Volunteer::factory()->for($user)->create(['city' => 'Москва']);
            $category = Category::factory()->create(['title' => 'Помощь животным', 'description' => 'Поддержка городских приютов.']);
            $start = now()->subWeek()->setTime(10, 0);
            $end = $start->copy()->addHours(2);
            $events = Event::factory()->for($coordinator, 'coordinator')->for($category)->state([
                'address' => 'Москва, ул. Примерная, 12',
                'description' => 'Уход за животными и уборка территории приюта.',
            ]);
            $past = $events->create(['title' => 'Субботник в приюте', 'start_at' => $start, 'end_at' => $end, 'registration_open' => false]);
            $upcoming = $events->create(['title' => 'Помощь приюту для животных']);
            $registrations = EventRegistration::factory()->for($volunteer, 'volunteer');
            $registration = $registrations->for($past)->create(['registered_at' => $start->copy()->subDay()]);
            $registrations->for($upcoming)->create(['status' => 'cancelled']);
            $qr = EventQrCode::factory()->for($past)->create(['is_active' => false]);
            $attendance = Attendance::factory()->for($registration, 'registration')->for($qr, 'qrCode')->create([
                'check_out_at' => $end, 'credited_at' => $end, 'credited_minutes' => 120,
            ]);
            HourAdjustment::factory()->for($attendance)->create();
            EventPhoto::factory()->for($past)->create(['caption' => 'Волонтёры после субботника']);
            News::factory()->for($past)->for($coordinator, 'author')->create([
                'title' => 'Итоги субботника в приюте',
                'content' => 'Волонтёры убрали территорию и помогли подготовить вольеры.',
            ]);
        });
    }
}
