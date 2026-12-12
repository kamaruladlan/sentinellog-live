<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Incident;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $lead = User::create([
            'name' => 'Aisyah (Team Lead)',
            'email' => 'lead@sentinellog.test',
            'role' => 'lead',
            'password' => 'password', // hashed automatically by the User model cast
        ]);

        $staff = User::create([
            'name' => 'Hakim (IT Staff)',
            'email' => 'staff@sentinellog.test',
            'role' => 'staff',
            'password' => 'password',
        ]);

        $categories = collect([
            ['Phishing', 'Fraudulent emails or messages that try to steal credentials.'],
            ['Malware', 'Viruses, ransomware, trojans or other malicious software.'],
            ['Unauthorized Access', 'Access to systems or data without permission.'],
            ['Data Leak', 'Confidential data exposed to unauthorised parties.'],
            ['Denial of Service', 'Service made unavailable by excessive traffic or requests.'],
            ['Other', 'Any security issue that does not fit the other categories.'],
        ])->mapWithKeys(fn ($c) => [
            $c[0] => Category::create(['name' => $c[0], 'description' => $c[1]]),
        ]);

        $samples = [
            ['Phishing email impersonating bursary office', 'Phishing', 'High', 'Investigating', 'Staff email (Outlook)', 3, $staff],
            ['Ransomware detected on finance PC', 'Malware', 'Critical', 'Open', 'PC-FIN-07', 1, $lead],
            ['Repeated failed admin logins on web server', 'Unauthorized Access', 'Medium', 'Resolved', 'web-srv-01', 10, $staff],
            ['Student records spreadsheet shared publicly', 'Data Leak', 'High', 'Closed', 'Google Drive folder', 21, $lead],
            ['Website slow due to traffic flood', 'Denial of Service', 'Medium', 'Resolved', 'Main website', 14, $staff],
            ['USB drive found in computer lab', 'Other', 'Low', 'Closed', 'Lab 2 PCs', 30, $staff],
        ];

        foreach ($samples as [$title, $cat, $sev, $status, $asset, $daysAgo, $user]) {
            Incident::create([
                'title' => $title,
                'category_id' => $categories[$cat]->id,
                'severity' => $sev,
                'status' => $status,
                'affected_asset' => $asset,
                'date_detected' => now()->subDays($daysAgo)->toDateString(),
                'description' => "Sample record: {$title}. Details recorded by the IT team for tracking.",
                'action_taken' => in_array($status, ['Resolved', 'Closed']) ? 'Issue contained and documented.' : null,
                'reported_by' => $user->id,
            ]);
        }
    }
}
