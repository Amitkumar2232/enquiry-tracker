<?php

namespace Database\Seeders;

use App\Models\Enquiry;
use Illuminate\Database\Seeder;

class EnquirySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Ritika Sharma',
                'email' => 'ritika.sharma@gmail.com',
                'phone' => '98765 43210',
                'message' => 'Interested in the 2BHK listing near Sector 45.',
                'status' => 'New',
                'created_at' => '2026-07-22 10:00:00',
            ],
            [
                'name' => 'Karan Mehta',
                'email' => 'karan.mehta@outlook.com',
                'phone' => '91234 56789',
                'message' => 'Need pricing for commercial space in Andheri East.',
                'status' => 'New',
                'created_at' => '2026-07-23 11:30:00',
            ],
            [
                'name' => 'Fatima Sheikh',
                'email' => 'fatima.s@yahoo.com',
                'phone' => '99887 66554',
                'message' => 'Looking for a 3BHK with parking in Bandra.',
                'status' => 'Contacted',
                'created_at' => '2026-07-20 09:15:00',
            ],
            [
                'name' => 'Aditya Rao',
                'email' => 'aditya.rao@gmail.com',
                'phone' => '97654 32109',
                'message' => 'Want to schedule a site visit this weekend.',
                'status' => 'Contacted',
                'created_at' => '2026-07-21 14:00:00',
            ],
            [
                'name' => 'Priya Nair',
                'email' => 'priya.nair@hotmail.com',
                'phone' => '96543 21098',
                'message' => 'Enquiry about rental deposit and lease terms.',
                'status' => 'Closed',
                'created_at' => '2026-07-18 16:45:00',
            ],
            [
                'name' => 'Rahul Verma',
                'email' => 'rahul.verma@gmail.com',
                'phone' => '95432 10987',
                'message' => 'Interested in studio apartment near metro station.',
                'status' => 'Contacted',
                'created_at' => '2026-07-19 08:20:00',
            ],
            [
                'name' => 'Sneha Patel',
                'email' => 'sneha.patel@icloud.com',
                'phone' => '94321 09876',
                'message' => 'Need info on payment plans for under-construction project.',
                'status' => 'Contacted',
                'created_at' => '2026-07-17 12:10:00',
            ],
        ];

        foreach ($data as $item) {
            Enquiry::create($item);
        }
    }
}
