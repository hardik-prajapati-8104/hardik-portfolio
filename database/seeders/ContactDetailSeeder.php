<?php

namespace Database\Seeders;

use App\Models\ContactDetail;
use Illuminate\Database\Seeder;

class ContactDetailSeeder extends Seeder
{
    public function run(): void
    {
        ContactDetail::firstOrCreate(['company_name' => 'Crimson Corporation'], [
            'email' => 'hello@crimson-corp.test',
            'alternative_email' => 'support@crimson-corp.test',
            'phone' => '+91 98765 43210',
            'whatsapp' => '+91 98765 43210',
            'address' => "Corporate Tower, 12th Floor\nBusiness District, Mumbai 400001, India",
            'google_maps_url' => 'https://maps.google.com/?q=Mumbai',
            'website_url' => 'https://crimson-corp.test',
            'facebook_url' => 'https://facebook.com/',
            'instagram_url' => 'https://instagram.com/',
            'linkedin_url' => 'https://linkedin.com/',
            'youtube_url' => 'https://youtube.com/',
            'twitter_url' => 'https://x.com/',
            'footer_description' => 'We deliver dependable, premium corporate services. Reach out and our team will respond within one business day.',
            'is_active' => true,
        ]);
    }
}
