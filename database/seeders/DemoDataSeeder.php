<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Contact;
use App\Models\SiteVisit;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Sample enquiries / visits so a fresh install shows real (database-backed) figures. */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        Contact::factory()->count(140)->create();

        // Give handled enquiries a handler.
        $handlerIds = User::pluck('id')->all();
        Contact::whereIn('status', ['completed', 'rejected', 'in_progress'])->get()->each(function (Contact $c) use ($handlerIds) {
            // Read the timestamp while Eloquent still treats it as a date.
            $handledAt = $c->created_at->copy()->addDays(rand(1, 5));
            $c->timestamps = false;
            $c->update(['handled_by' => $handlerIds[array_rand($handlerIds)], 'handled_at' => $handledAt]);
        });

        // ~6 months of unique daily visitors.
        $rows = [];
        for ($d = 0; $d < 180; $d++) {
            $day = now()->subDays($d)->toDateString();
            $n = rand(4, 28);
            for ($i = 0; $i < $n; $i++) {
                $rows[] = [
                    'visitor_hash' => hash('sha256', "seed-$d-$i"), 'visited_on' => $day, 'path' => '/',
                    'user_agent' => 'seeded', 'created_at' => $day.' 10:00:00', 'updated_at' => $day.' 10:00:00',
                ];
            }
            if (count($rows) > 1000) {
                SiteVisit::insert($rows);
                $rows = [];
            }
        }
        $rows && SiteVisit::insert($rows);

        // A few activity entries for the timeline.
        $admin = User::where('email', 'admin@example.com')->first();
        foreach (['Reviewed pending enquiries' => 'note', 'Updated contact details' => 'updated', 'Exported enquiries to CSV' => 'export'] as $text => $action) {
            ActivityLog::record($action, $text, null, [], $admin?->id);
        }
    }
}
