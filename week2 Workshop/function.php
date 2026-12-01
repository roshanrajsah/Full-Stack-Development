<?php

$courses = [
    [
        "title" => "BSc (Hons) Computer Science",
        "description" => "Learn programming, software development, databases and modern computing technologies.",
        "image" => "images.jpg",
        "alt" => "Computer Science course",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],

    [
        "title" => "BSc (Hons) International Business Management",
        "description" => "Develop business knowledge, management skills and leadership abilities.",
        "image" => "images1.jpg",
        "alt" => "Business management course",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 1
        ]
    ]
];

function formatDuration($weeks) {
    return $weeks . ($weeks == 1 ? " week" : " weeks");
}

function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
        $courses
    );
}

function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + $course["category"]["Length"],
        0
    );
}

?>
