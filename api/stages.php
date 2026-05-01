<?php
header('Content-Type: application/json');

// Mock Data for Election Stages
$stages = [
    [
        "id" => "stage_1",
        "title" => "Voter Registration",
        "category" => "Pre-Election",
        "description" => "The process where eligible citizens register themselves to vote in the upcoming election. This ensures that the electoral roll is updated.",
        "start_date" => "2026-06-01T09:00:00",
        "end_date" => "2026-07-31T17:00:00",
        "guides" => [
            [
                "first_name" => "Alice",
                "last_name" => "Smith",
                "role" => "Registration Officer",
                "linkedin" => "https://linkedin.com/in/alicesmith"
            ],
            [
                "first_name" => "John",
                "last_name" => "Doe",
                "role" => "Volunteer",
                "linkedin" => "https://linkedin.com/in/johndoe"
            ]
        ]
    ],
    [
        "id" => "stage_2",
        "title" => "Candidate Nomination",
        "category" => "Pre-Election",
        "description" => "Eligible candidates officially file their nomination papers to contest in the election.",
        "start_date" => "2026-08-15T10:00:00",
        "end_date" => "2026-08-25T15:00:00",
        "guides" => [
            [
                "first_name" => "Sarah",
                "last_name" => "Connor",
                "role" => "Election Analyst",
                "linkedin" => "https://linkedin.com/in/sarahconnor"
            ]
        ]
    ],
    [
        "id" => "stage_3",
        "title" => "Scrutiny of Nominations",
        "category" => "Pre-Election",
        "description" => "The Election Commission reviews the submitted nomination papers to ensure they meet all legal requirements.",
        "start_date" => "2026-08-26T10:00:00",
        "end_date" => "2026-08-28T17:00:00",
        "guides" => [
            [
                "first_name" => "Michael",
                "last_name" => "Lawson",
                "role" => "Legal Advisor",
                "linkedin" => "https://linkedin.com/in/michaellawson"
            ]
        ]
    ],
    [
        "id" => "stage_4",
        "title" => "Election Campaigning",
        "category" => "Pre-Election",
        "description" => "Candidates and political parties present their manifestos and campaign to win the support of voters.",
        "start_date" => "2026-09-01T08:00:00",
        "end_date" => "2026-10-15T18:00:00",
        "guides" => [
            [
                "first_name" => "Emma",
                "last_name" => "Watson",
                "role" => "Media Coordinator",
                "linkedin" => "https://linkedin.com/in/emmawatson"
            ],
            [
                "first_name" => "David",
                "last_name" => "Chen",
                "role" => "Campaign Monitor",
                "linkedin" => "https://linkedin.com/in/davidchen"
            ]
        ]
    ],
    [
        "id" => "stage_5",
        "title" => "Awareness Campaign Break",
        "category" => "Informational Break",
        "description" => "A mandatory pause in campaigning specifically aimed at spreading voter awareness and educating citizens on how to cast their vote.",
        "start_date" => "2026-10-16T10:00:00",
        "end_date" => "2026-10-16T11:00:00", // 60 minutes
        "guides" => [
            [
                "first_name" => "Priya",
                "last_name" => "Sharma",
                "role" => "Education Officer",
                "linkedin" => "https://linkedin.com/in/priyasharma"
            ]
        ]
    ],
    [
        "id" => "stage_6",
        "title" => "Voting Day",
        "category" => "Election Day",
        "description" => "Registered voters visit their designated polling booths to cast their ballots.",
        "start_date" => "2026-10-20T07:00:00",
        "end_date" => "2026-10-20T18:00:00",
        "guides" => [
            [
                "first_name" => "Robert",
                "last_name" => "Ford",
                "role" => "Chief Polling Officer",
                "linkedin" => "https://linkedin.com/in/robertford"
            ],
            [
                "first_name" => "Lisa",
                "last_name" => "Kudrow",
                "role" => "Security Liaison",
                "linkedin" => "https://linkedin.com/in/lisakudrow"
            ]
        ]
    ],
    [
        "id" => "stage_7",
        "title" => "Counting of Votes",
        "category" => "Post-Election",
        "description" => "The cast votes are securely counted in the presence of authorized representatives and officials.",
        "start_date" => "2026-10-22T08:00:00",
        "end_date" => "2026-10-23T20:00:00",
        "guides" => [
            [
                "first_name" => "James",
                "last_name" => "Gordon",
                "role" => "Counting Supervisor",
                "linkedin" => "https://linkedin.com/in/jamesgordon"
            ]
        ]
    ],
    [
        "id" => "stage_8",
        "title" => "Declaration of Results",
        "category" => "Post-Election",
        "description" => "The Election Commission officially announces the winners and the final vote tallies.",
        "start_date" => "2026-10-24T12:00:00",
        "end_date" => "2026-10-24T14:00:00",
        "guides" => [
            [
                "first_name" => "Olivia",
                "last_name" => "Pope",
                "role" => "Official Spokesperson",
                "linkedin" => "https://linkedin.com/in/oliviapope"
            ]
        ]
    ]
];

// Handle parameters
$search = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';
$category = isset($_GET['category']) ? strtolower(trim($_GET['category'])) : '';

$filteredStages = array_filter($stages, function($stage) use ($search, $category) {
    $matchSearch = true;
    $matchCategory = true;

    if ($search !== '') {
        $inTitle = strpos(strtolower($stage['title']), $search) !== false;
        
        // Check guides
        $inGuides = false;
        foreach ($stage['guides'] as $guide) {
            $fullName = strtolower($guide['first_name'] . ' ' . $guide['last_name']);
            if (strpos($fullName, $search) !== false) {
                $inGuides = true;
                break;
            }
        }
        
        $matchSearch = $inTitle || $inGuides;
    }

    if ($category !== '' && $category !== 'all') {
        $matchCategory = strtolower($stage['category']) === $category;
    }

    return $matchSearch && $matchCategory;
});

// Re-index array after filtering
echo json_encode(array_values($filteredStages));
?>
