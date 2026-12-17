
<?php

$people = [
    [
        "name" => "Raghad Talal",
        "role" => "Developer",
        "skills" => ["PHP", "MySQL", "JavaScript"],
        "image_url" => "https://i.pravatar.cc/150?img=47"
    ],
    [
        "name" => "Anas",
        "role" => "Manager",
        "skills" => ["Leadership", "Planning", "Management"],
        "image_url" => "https://i.pravatar.cc/150?img=12"
    ],
    [
        "name" => "Enas",
        "role" => "Designer",
        "skills" => ["Figma", "UI/UX", "Photoshop"],
        "image_url" => "https://i.pravatar.cc/150?img=5"
    ],
    [
        "name" => "Reem",
        "role" => "Analyst",
        "skills" => ["Python", "Excel", "SQL"],
        "image_url" => "https://i.pravatar.cc/150?img=9"
    ],
    [
        "name" => "Mohmad",
        "role" => "Tester",
        "skills" => ["Testing", "Debugging", "Selenium"],
        "image_url" => "https://i.pravatar.cc/150?img=11"
    ]
];

function getCardColor(string $role): string {
    return match($role) {
        "Developer" => "#7c4dff",
        "Designer" => "#ff4081",
        "Manager" => "#00bfa5",
        "Analyst" => "#ff6d00",
        "Tester" => "#2979ff",
        default => "#757575"
    };
}

function renderCard($person) {
    $name = htmlspecialchars($person["name"]);
    $role = htmlspecialchars($person["role"]);
    $image = htmlspecialchars($person["image_url"]);
    $skills = htmlspecialchars(implode(", ", $person["skills"]));
    $color = getCardColor($person["role"]);

    return "
        <div class='card'>
            <img src='$image' alt='$name'>
            <h2>$name</h2>
            <span class='role' style='background-color: $color'>
                $role
            </span>
            <p>$skills</p>
        </div>
    ";
}

$totalPeople = count($people);
$currentDate = date("F j, Y");

$searchQuery = $_GET["search"] ?? "";

if (!is_string($searchQuery)) {
    $searchQuery = "";
}

$searchQuery = trim($searchQuery);

if ($searchQuery !== "") {
    $people = array_filter($people, function($p) use ($searchQuery) {
        return stripos($p["name"], $searchQuery) !== false;
    });
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profile Card Generator</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f7;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .stats {
            background-color: white;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        form {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        input {
            padding: 12px;
            width: 300px;
            min-width: 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            background-color: #7c4dff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background-color: #6035d4;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 12px #00000010;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
        }

        .card h2 {
            font-size: 20px;
        }

        .role {
            display: inline-block;
            color: white;
            padding: 7px 15px;
            border-radius: 20px;
        }

        .card p {
            color: #666;
            line-height: 1.6;
        }

        .empty {
            text-align: center;
            color: #777;
        }

    </style>

</head>

<body>

    <h1>Profile Card Generator</h1>

    <div class="stats">

        <p>Total People: <?= $totalPeople ?></p>

        <p>Current Date: <?= $currentDate ?></p>

    </div>

    <form method="GET">

        <input
            type="text"
            name="search"
            placeholder="Search by name..."
            value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>"
        >

        <button type="submit">Search</button>

    </form>

    <div class="grid">

        <?php

        foreach ($people as $person) {
            echo renderCard($person);
        }

        ?>

    </div>

    <?php if (empty($people)): ?>

        <p class="empty">No people found.</p>

    <?php endif; ?>

</body>

</html>
