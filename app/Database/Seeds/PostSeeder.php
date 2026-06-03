<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('posts')->countAllResults() > 0) {
            return;
        }

        $user = $this->db->table('users')
            ->where('email', 'demo@campus.local')
            ->get()
            ->getRow();

        if ($user === null) {
            throw new \RuntimeException('Run UserSeeder first.');
        }

        $userId = (int) $user->id;

        $posts = [
            ['Welcome to the Campus Bulletin Board', 'announcement'],
            ['Study Group for CS101', 'academic'],
            ['Lost and Found: Water Bottle', 'lost_found'],
            ['Cafeteria Menu This Week', 'announcement'],
            ['Library Extended Hours', 'announcement'],
            ['Sports Club Recruitment', 'event'],
            ['Career Fair Next Month', 'event'],
            ['Dormitory Quiet Hours Reminder', 'announcement'],
            ['Free Tutoring Sessions Available', 'academic'],
            ['Campus Wi-Fi Maintenance Notice', 'announcement'],
            ['Student Council Elections', 'announcement'],
            ['Parking Permit Renewal', 'announcement'],
            ['Green Campus Initiative', 'general'],
            ['Mental Health Awareness Week', 'event'],
            ['Graduation Ceremony Details', 'event'],
            ['Internship Opportunities', 'academic'],
            ['Club Fair Saturday', 'event'],
        ];

        $rows = [];

        foreach ($posts as $i => [$title, $category]) {
            $rows[] = [
                'user_id'    => $userId,
                'title'      => $title,
                'body'       => 'Details for: ' . $title . '. Check the board for updates or reply below with questions.',
                'category'   => $category,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . $i . ' days')),
            ];
        }

        $this->db->table('posts')->insertBatch($rows);
    }
}
