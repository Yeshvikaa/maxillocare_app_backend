<?php
include 'includes/config.php';

$questions = [
    [
        "id" => "q1",
        "en" => "Pain level (0-10)?",
        "ta" => "வலி நிலை (0-10)?",
        "type" => "numeric"
    ],
    [
        "id" => "q2",
        "en" => "Is there swelling?",
        "ta" => "வீக்கம் இருக்கிறதா?",
        "type" => "single_choice",
        "options" => ["None", "Mild", "Moderate", "Severe"]
    ],
    [
        "id" => "q3",
        "en" => "Any bleeding?",
        "ta" => "இரத்தம் வருகிறதா?",
        "type" => "yes_no"
    ],
    [
        "id" => "q4",
        "en" => "Difficulty chewing?",
        "ta" => "மெல்ல சிரமம் உள்ளதா?",
        "type" => "yes_no"
    ]
];

$title = json_encode([
    "en" => "Trauma Follow-up",
    "ta" => "அதிர்ச்சி பின்தொடர்தல்"
]);

$stmt = $conn->prepare(
    "INSERT INTO questionnaires (title, questionnaire_type, questions)
     VALUES (?, ?, ?)"
);

$type = "trauma";
$questionsJson = json_encode($questions);

$stmt->bind_param("sss", $title, $type, $questionsJson);
$stmt->execute();

echo json_encode([
    "status" => "success",
    "message" => "Questionnaire inserted"
]);

$conn->close();
