<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Vitae - {{ $data['name'] }}</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f2ef;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }
        .container { max-width: 800px; margin: 0 auto; }
        .card {
            background: white; border-radius: 8px; padding: 24px;
            margin-bottom: 16px;
            box-shadow: 0 0 0 1px rgba(0,0,0,0.08), 0 4px 4px rgba(0,0,0,0.04);
        }
        .header-profile { display: flex; align-items: center; gap: 20px; }
        
        .profile-pic {
            width: 100px; height: 100px;
            border-radius: 50%;
            object-fit: cover; /* Agar foto tidak gepeng */
            border: 2px solid #0a66c2;
        }

        .header-info h1 { font-size: 24px; margin-bottom: 4px; }
        .header-info p { color: #666; font-size: 16px; }
        .contact-info { margin-top: 10px; font-size: 14px; color: #0a66c2; font-weight: 600; }
        h2 {
            font-size: 20px; margin-bottom: 16px; color: #191919;
            border-bottom: 1px solid #eee; padding-bottom: 10px;
        }
        .item { margin-bottom: 15px; }
        .item-title { font-weight: 700; font-size: 16px; }
        .item-subtitle { font-size: 14px; color: #666; }
        .item-date { font-size: 14px; color: #666; margin-bottom: 5px; }
        .skills-container { display: flex; flex-wrap: wrap; gap: 10px; }
        .skill-tag {
            background-color: #eef3f8; color: #444; padding: 8px 16px;
            border-radius: 20px; font-size: 14px; font-weight: 600;
            border: 1px solid #dce6f1;
        }
        @media (max-width: 600px) {
            .header-profile { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="card">
            <div class="header-profile">
                <img src="{{ asset('PP.png') }}" alt="Foto Naufal" class="profile-pic">
                
                <div class="header-info">
                    <h1>{{ $data['name'] }}</h1>
                    <p>{{ $data['role'] }}</p>
                    <div class="contact-info">
                        {{ $data['email'] }} | {{ $data['phone'] }} <br>
                        {{ $data['linkedin'] }}
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Tentang Saya</h2>
            <p>{{ $data['summary'] }}</p>
        </div>

        <div class="card">
            <h2>Pendidikan</h2>
            @foreach($data['education'] as $edu)
            <div class="item">
                <div class="item-title">{{ $edu['school'] }}</div>
                <div class="item-subtitle">{{ $edu['degree'] }}</div>
                <div class="item-date">{{ $edu['year'] }}</div>
                @if($edu['gpa'])
                    <div class="item-subtitle">IPK: {{ $edu['gpa'] }}</div>
                @endif
            </div>
            @endforeach
        </div>

        <div class="card">
            <h2>Keahlian</h2>
            <div class="skills-container">
                @foreach($data['skills'] as $skill)
                    <span class="skill-tag">{{ $skill }}</span>
                @endforeach
            </div>
        </div>

    </div>

</body>
</html>