<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CvController extends Controller
{
    public function index()
    {
        $data = [
            'name' => 'Naufal Arvin Fathurrahman',
            'role' => 'Mahasiswa Ilmu Komputer',
            
            'email' => '105222017@student.universitaspertamina.ac.id', 
            'phone' => '+62 812 162 006 84',
            'linkedin' => 'https://www.linkedin.com/in/naufal-arvin-fathurrahman-3670403a2/',
            
            'summary' => 'Mahasiswa tingkat akhir dengan minat mendalam pada Game Programmer, Insinyur Software, Senior Software Engineer, dan Game Developer. Memiliki pengalaman dalam membuat proyek pribadi berupa game ataupun simulasi tingkat lanjut.',
            
            'education' => [
                [
                    'school' => 'Universitas Pertamina',
                    'degree' => 'S1 Ilmu Komputer',
                    'year' => '2022 - Sekarang',
                    'gpa' => '2.00/4.00'
                ],
                [
                    'school' => 'SMAN 1 Kedungwaru',
                    'degree' => 'Jurusan IPA',
                    'year' => '2019 - 2022',
                    'gpa' => null 
                ]
            ],
            
            'skills' => [
                'C++', 'Python', 'HTML', 'CSS', 'JavaScript', 
                'JSON', 'HPP', 'Laravel', 'MySQL', 'Git'
            ]
        ];

        return view('welcome', compact('data'));
    }
}