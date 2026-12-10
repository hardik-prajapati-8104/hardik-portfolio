<?php

namespace Database\Factories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Contact> */
class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        $subjects = [
            'Request for a product demo', 'Pricing and plans question', 'Partnership opportunity',
            'Support needed with my account', 'Bulk order enquiry', 'Feedback about your service',
            'Request for a callback', 'Invoice and billing question', 'Job application follow-up',
            'Website issue report', 'Custom integration request', 'Quotation request',
        ];

        $status = fake()->randomElement([
            'new', 'new', 'pending', 'pending', 'pending', 'in_progress', 'in_progress',
            'completed', 'completed', 'completed', 'completed', 'rejected',
        ]);
        $created = fake()->dateTimeBetween('-14 months', 'now');

        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('+91 9#########'),
            'subject' => fake()->randomElement($subjects),
            'message' => fake()->paragraphs(2, true),
            'status' => $status,
            'ip_address' => fake()->ipv4(),
            'user_agent' => 'Mozilla/5.0 (seeded)',
            'created_at' => $created,
            'updated_at' => $created,
        ];
    }
}
