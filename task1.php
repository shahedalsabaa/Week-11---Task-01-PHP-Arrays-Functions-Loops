<?php
// 1. مصفوفة الأشخاص (5 أشخاص بالأدوار والمهارات والصور)
$people = [
    [
        "name" => "Ahmad Hassan",
        "role" => "Developer",
        "skills" => ["PHP", "MySQL", "JavaScript"],
        "image_url" => "https://i.pravatar.cc/150?img=1"
    ],
    [
        "name" => "Sara Ali",
        "role" => "Designer",
        "skills" => ["Figma", "Photoshop", "Illustrator"],
        "image_url" => "https://i.pravatar.cc/150?img=5"
    ],
    [
        "name" => "Omar Khalid",
        "role" => "Manager",
        "skills" => ["Agile", "Scrum", "Leadership"],
        "image_url" => "https://i.pravatar.cc/150?img=3"
    ],
    [
        "name" => "Lina Mahmoud",
        "role" => "Analyst",
        "skills" => ["Excel", "Power BI", "SQL"],
        "image_url" => "https://i.pravatar.cc/150?img=9"
    ],
    [
        "name" => "Yousef Nabil",
        "role" => "Tester",
        "skills" => ["Selenium", "Manual Testing", "JIRA"],
        "image_url" => "https://i.pravatar.cc/150?img=8"
    ]
];

// 5. الدوال الجاهزة: العدد الكلي والتاريخ الحالي
$totalPeople = count($people);
$currentDate = date("F j, Y");

// 6. نموذج البحث والفلترة عبر GET (بحث جزئي غير حساس لحالة الأحرف)
$searchQuery = trim($_GET["search"] ?? "");
$filteredPeople = $people;

if ($searchQuery !== "") {
    $filteredPeople = array_filter($people, function ($person) use ($searchQuery) {
        return stripos($person["name"], $searchQuery) !== false;
    });
}

// 4. دالة تحديد اللون حسب الدور
function getCardColor(string $role): string
{
    return match ($role) {
        "Developer" => "#7c4dff", // بنفسجي
        "Designer"  => "#ff4081", // وردي
        "Manager"   => "#00bfa5", // أخضر
        "Analyst"   => "#ff6d00", // برتقالي
        "Tester"    => "#2979ff", // أزرق
        default     => "#757575", // رمادي افتراضي
    };
}

// 2. دالة بناء وإرجاع كود HTML الخاص بالبطاقة
function renderCard(array $person): string
{
    $name = htmlspecialchars($person["name"], ENT_QUOTES, "UTF-8");
    $role = htmlspecialchars($person["role"], ENT_QUOTES, "UTF-8");
    $imageUrl = htmlspecialchars($person["image_url"], ENT_QUOTES, "UTF-8");
    $skillsText = htmlspecialchars(implode(", ", $person["skills"]), ENT_QUOTES, "UTF-8");
    $color = getCardColor($person["role"]);

    return "
    <div class='card'>
        <img src='{$imageUrl}' alt='{$name}' class='avatar'>
        <h3>{$name}</h3>
        <span class='badge' style='background-color: {$color};'>{$role}</span>
        <p class='skills'><strong>Skills:</strong> {$skillsText}</p>
    </div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Card Generator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #222;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        .stats {
            display: flex;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .stat-box {
            background: #ffffff;
            padding: 15px 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            font-size: 16px;
        }
        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .search-form input {
            flex: 1;
            min-width: 220px;
            padding: 10px 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }
        .search-form button,
        .search-form a {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            background-color: #333;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }
        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.07);
        }
        .avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 12px;
        }
        .badge {
            display: inline-block;
            color: #fff;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin: 6px 0 10px;
        }
        .skills {
            font-size: 14px;
            color: #555;
            margin: 0;
        }
        .no-results {
            grid-column: 1 / -1;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .footer {
            margin-top: 35px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="stats">
            <div class="stat-box">Total People: <strong><?= $totalPeople ?></strong></div>
            <div class="stat-box">Date: <strong><?= htmlspecialchars($currentDate, ENT_QUOTES, "UTF-8") ?></strong></div>
        </div>

        <form method="GET" action="" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Search by name..."
                value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, "UTF-8") ?>"
            >
            <button type="submit">Search</button>
            <?php if ($searchQuery !== ""): ?>
                <a href="task1.php">Reset</a>
            <?php endif; ?>
        </form>

        <!-- 3. حلقة foreach لطباعة البطاقات -->
        <div class="cards-grid">
            <?php if (!empty($filteredPeople)): ?>
                <?php foreach ($filteredPeople as $person): ?>
                    <?= renderCard($person) ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <p>No names match your search.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="footer">
            Al-Aqsa University - Web Development 1
        </div>
    </div>
</body>
</html>