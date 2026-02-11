<?php
// question_bank.php

function get_question_bank() {

  $mcq = [

    [
      "key" => "mcq_01",
      "prompt" => "What is a software process?",
      "choices" => [
        "A" => "A computer program",
        "B" => "A structured set of activities to develop software",
        "C" => "A programming language",
        "D" => "A hardware component"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_02",
      "prompt" => "Why are software processes important?",
      "choices" => [
        "A" => "They reduce hardware cost",
        "B" => "They help manage complex projects",
        "C" => "They replace programmers",
        "D" => "They remove testing"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_03",
      "prompt" => "Which of the following is NOT a software process activity?",
      "choices" => [
        "A" => "Specification",
        "B" => "Design",
        "C" => "Cooking",
        "D" => "Validation"
      ],
      "answer" => "C"
    ],
    [
      "key" => "mcq_04",
      "prompt" => "Software specification focuses on ____.",
      "choices" => [
        "A" => "how fast the system runs",
        "B" => "what the system should do",
        "C" => "coding the system",
        "D" => "testing the system"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_05",
      "prompt" => "Design and implementation involve ____.",
      "choices" => [
        "A" => "writing user manuals",
        "B" => "converting requirements into a working system",
        "C" => "removing bugs only",
        "D" => "planning schedules"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_06",
      "prompt" => "Software validation ensures that the software ____.",
      "choices" => [
        "A" => "runs fast",
        "B" => "meets customer requirements",
        "C" => "has no code",
        "D" => "uses new technology"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_07",
      "prompt" => "Which activity usually uses testing?",
      "choices" => [
        "A" => "Specification",
        "B" => "Validation",
        "C" => "Planning",
        "D" => "Design"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_08",
      "prompt" => "Software evolution occurs ____.",
      "choices" => [
        "A" => "before development",
        "B" => "after delivery",
        "C" => "only during design",
        "D" => "before planning"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_09",
      "prompt" => "Why does software need to evolve?",
      "choices" => [
        "A" => "Technology and user needs change",
        "B" => "Testing is complete",
        "C" => "Design is finished",
        "D" => "Coding stops"
      ],
      "answer" => "A"
    ],
    [
      "key" => "mcq_10",
      "prompt" => "A software process description includes activities, roles, products, and ____.",
      "choices" => [
        "A" => "colors",
        "B" => "conditions",
        "C" => "prices",
        "D" => "logos"
      ],
      "answer" => "B"
    ],

    [
      "key" => "mcq_11",
      "prompt" => "Plan-driven processes emphasize ____.",
      "choices" => [
        "A" => "flexibility",
        "B" => "detailed planning",
        "C" => "minimal documentation",
        "D" => "rapid change"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_12",
      "prompt" => "Plan-driven approaches work best when requirements are ____.",
      "choices" => [
        "A" => "changing",
        "B" => "unclear",
        "C" => "stable",
        "D" => "unknown"
      ],
      "answer" => "C"
    ],
    [
      "key" => "mcq_13",
      "prompt" => "Agile processes focus on ____.",
      "choices" => [
        "A" => "rigid plans",
        "B" => "flexibility and feedback",
        "C" => "long schedules",
        "D" => "fixed documentation"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_14",
      "prompt" => "Agile development delivers software in ____.",
      "choices" => [
        "A" => "one final version",
        "B" => "small increments",
        "C" => "unfinished code",
        "D" => "long phases"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_15",
      "prompt" => "Which approach emphasizes customer collaboration?",
      "choices" => [
        "A" => "Waterfall",
        "B" => "Plan-driven",
        "C" => "Agile",
        "D" => "Traditional"
      ],
      "answer" => "C"
    ],

    [
      "key" => "mcq_16",
      "prompt" => "A software process model is a ____ representation of a process.",
      "choices" => [
        "A" => "complex",
        "B" => "simplified",
        "C" => "physical",
        "D" => "random"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_17",
      "prompt" => "The waterfall model follows a ____ sequence.",
      "choices" => [
        "A" => "random",
        "B" => "parallel",
        "C" => "iterative",
        "D" => "sequential"
      ],
      "answer" => "D"
    ],
    [
      "key" => "mcq_18",
      "prompt" => "Which is the first phase of the waterfall model?",
      "choices" => [
        "A" => "Design",
        "B" => "Testing",
        "C" => "Requirements analysis",
        "D" => "Maintenance"
      ],
      "answer" => "C"
    ],
    [
      "key" => "mcq_19",
      "prompt" => "An advantage of the waterfall model is that it is ____.",
      "choices" => [
        "A" => "flexible",
        "B" => "easy to understand",
        "C" => "risk-driven",
        "D" => "change-friendly"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_20",
      "prompt" => "A major problem with the waterfall model is handling ____.",
      "choices" => [
        "A" => "documentation",
        "B" => "planning",
        "C" => "changes",
        "D" => "design"
      ],
      "answer" => "C"
    ],

    [
      "key" => "mcq_21",
      "prompt" => "Incremental development delivers software ____.",
      "choices" => [
        "A" => "all at once",
        "B" => "step by step",
        "C" => "after maintenance",
        "D" => "without testing"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_22",
      "prompt" => "One benefit of incremental development is ____.",
      "choices" => [
        "A" => "late delivery",
        "B" => "early user feedback",
        "C" => "higher cost",
        "D" => "more errors"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_23",
      "prompt" => "Incremental development reduces the ____ of change.",
      "choices" => [
        "A" => "importance",
        "B" => "cost",
        "C" => "risk",
        "D" => "speed"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_24",
      "prompt" => "A problem with incremental development is ____.",
      "choices" => [
        "A" => "no user feedback",
        "B" => "poor system structure if unmanaged",
        "C" => "late delivery",
        "D" => "no testing"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_25",
      "prompt" => "Reuse-oriented software engineering focuses on ____.",
      "choices" => [
        "A" => "new development only",
        "B" => "existing software components",
        "C" => "hardware reuse",
        "D" => "manual coding"
      ],
      "answer" => "B"
    ],

    [
      "key" => "mcq_26",
      "prompt" => "Which is a benefit of reuse-oriented development?",
      "choices" => [
        "A" => "Higher cost",
        "B" => "Reduced development time",
        "C" => "More bugs",
        "D" => "No testing"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_27",
      "prompt" => "Requirements engineering involves identifying and documenting ____.",
      "choices" => [
        "A" => "programming languages",
        "B" => "system services and constraints",
        "C" => "hardware parts",
        "D" => "network tools"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_28",
      "prompt" => "Which is NOT an activity in requirements engineering?",
      "choices" => [
        "A" => "Feasibility study",
        "B" => "Elicitation",
        "C" => "Validation",
        "D" => "Compilation"
      ],
      "answer" => "D"
    ],
    [
      "key" => "mcq_29",
      "prompt" => "Software design focuses on the system’s ____.",
      "choices" => [
        "A" => "price",
        "B" => "architecture",
        "C" => "users",
        "D" => "schedule"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_30",
      "prompt" => "Validation ensures that the system meets ____ needs.",
      "choices" => [
        "A" => "developer",
        "B" => "user",
        "C" => "technical",
        "D" => "business only"
      ],
      "answer" => "B"
    ],

    [
      "key" => "mcq_31",
      "prompt" => "Which testing checks the complete system?",
      "choices" => [
        "A" => "Unit testing",
        "B" => "System testing",
        "C" => "Code review",
        "D" => "Design testing"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_32",
      "prompt" => "Acceptance testing is done to ensure ____.",
      "choices" => [
        "A" => "code quality",
        "B" => "user satisfaction",
        "C" => "fast performance",
        "D" => "design accuracy"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_33",
      "prompt" => "Coping with change requires processes that are ____.",
      "choices" => [
        "A" => "rigid",
        "B" => "flexible",
        "C" => "fixed",
        "D" => "unchanging"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_34",
      "prompt" => "Prototyping helps clarify ____.",
      "choices" => [
        "A" => "budgets",
        "B" => "requirements",
        "C" => "deadlines",
        "D" => "hardware"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_35",
      "prompt" => "Incremental delivery allows users to receive software ____.",
      "choices" => [
        "A" => "late",
        "B" => "early",
        "C" => "after maintenance",
        "D" => "after final testing"
      ],
      "answer" => "B"
    ],

    [
      "key" => "mcq_36",
      "prompt" => "The spiral model is driven by ____.",
      "choices" => [
        "A" => "documentation",
        "B" => "risk",
        "C" => "time",
        "D" => "budget"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_37",
      "prompt" => "Which model focuses on risk analysis?",
      "choices" => [
        "A" => "Waterfall",
        "B" => "Incremental",
        "C" => "Spiral",
        "D" => "Agile"
      ],
      "answer" => "C"
    ],
    [
      "key" => "mcq_38",
      "prompt" => "RUP stands for ____.",
      "choices" => [
        "A" => "Rapid Unified Process",
        "B" => "Rational Unified Process",
        "C" => "Random User Process",
        "D" => "Real Unified Program"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_39",
      "prompt" => "RUP is best described as a ____.",
      "choices" => [
        "A" => "rigid model",
        "B" => "flexible framework",
        "C" => "programming language",
        "D" => "testing tool"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_40",
      "prompt" => "Which is NOT a phase of RUP?",
      "choices" => [
        "A" => "Inception",
        "B" => "Elaboration",
        "C" => "Construction",
        "D" => "Deployment"
      ],
      "answer" => "D"
    ],

    [
      "key" => "mcq_41",
      "prompt" => "The inception phase focuses on ____.",
      "choices" => [
        "A" => "coding",
        "B" => "project scope",
        "C" => "testing",
        "D" => "maintenance"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_42",
      "prompt" => "The elaboration phase focuses on ____.",
      "choices" => [
        "A" => "risk analysis and architecture",
        "B" => "final delivery",
        "C" => "maintenance",
        "D" => "user training"
      ],
      "answer" => "A"
    ],
    [
      "key" => "mcq_43",
      "prompt" => "The construction phase mainly involves ____.",
      "choices" => [
        "A" => "planning",
        "B" => "coding and testing",
        "C" => "requirements gathering",
        "D" => "risk assessment"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_44",
      "prompt" => "The transition phase focuses on ____.",
      "choices" => [
        "A" => "delivery to users",
        "B" => "system design",
        "C" => "risk analysis",
        "D" => "planning"
      ],
      "answer" => "A"
    ],
    [
      "key" => "mcq_45",
      "prompt" => "Software process improvement aims to improve ____.",
      "choices" => [
        "A" => "hardware speed",
        "B" => "efficiency and quality",
        "C" => "network performance",
        "D" => "programming syntax"
      ],
      "answer" => "B"
    ],

    [
      "key" => "mcq_46",
      "prompt" => "Software process models help teams ____ development.",
      "choices" => [
        "A" => "ignore",
        "B" => "manage",
        "C" => "avoid",
        "D" => "delay"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_47",
      "prompt" => "Choosing the right process depends on ____.",
      "choices" => [
        "A" => "project requirements",
        "B" => "developer age",
        "C" => "company logo",
        "D" => "internet speed"
      ],
      "answer" => "A"
    ],
    [
      "key" => "mcq_48",
      "prompt" => "Agile methods are best at handling ____.",
      "choices" => [
        "A" => "stable requirements",
        "B" => "changing requirements",
        "C" => "rigid plans",
        "D" => "fixed schedules"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_49",
      "prompt" => "Plan-driven processes emphasize ____.",
      "choices" => [
        "A" => "minimal documentation",
        "B" => "detailed documentation",
        "C" => "frequent change",
        "D" => "rapid release"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_50",
      "prompt" => "Frequent delivery of working software is a feature of ____.",
      "choices" => [
        "A" => "Waterfall",
        "B" => "Agile",
        "C" => "Plan-driven",
        "D" => "Traditional"
      ],
      "answer" => "B"
    ],

    [
      "key" => "mcq_51",
      "prompt" => "Software processes provide ____ to development activities.",
      "choices" => [
        "A" => "confusion",
        "B" => "structure",
        "C" => "delay",
        "D" => "risk"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_52",
      "prompt" => "Which best summarizes the goal of software processes?",
      "choices" => [
        "A" => "Write code faster",
        "B" => "Manage, build, and maintain software effectively",
        "C" => "Eliminate testing",
        "D" => "Avoid planning"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_53",
      "prompt" => "Software processes help ensure software is delivered ____.",
      "choices" => [
        "A" => "late",
        "B" => "on time",
        "C" => "without users",
        "D" => "without testing"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_54",
      "prompt" => "Software processes help control ____.",
      "choices" => [
        "A" => "project cost",
        "B" => "project quality",
        "C" => "project schedule",
        "D" => "all of the above"
      ],
      "answer" => "D"
    ],
    [
      "key" => "mcq_55",
      "prompt" => "A good software process improves ____.",
      "choices" => [
        "A" => "quality and reliability",
        "B" => "errors",
        "C" => "confusion",
        "D" => "delay"
      ],
      "answer" => "A"
    ],

    [
      "key" => "mcq_56",
      "prompt" => "Which model is most suitable for high-risk projects?",
      "choices" => [
        "A" => "Waterfall",
        "B" => "Incremental",
        "C" => "Spiral",
        "D" => "Plan-driven"
      ],
      "answer" => "C"
    ],
    [
      "key" => "mcq_57",
      "prompt" => "Which process best supports continuous feedback?",
      "choices" => [
        "A" => "Waterfall",
        "B" => "Agile",
        "C" => "Traditional",
        "D" => "Sequential"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_58",
      "prompt" => "Which model delivers usable software early?",
      "choices" => [
        "A" => "Waterfall",
        "B" => "Incremental",
        "C" => "Plan-driven",
        "D" => "Traditional"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_59",
      "prompt" => "Software evolution mainly occurs during ____.",
      "choices" => [
        "A" => "development only",
        "B" => "maintenance",
        "C" => "design",
        "D" => "planning"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_60",
      "prompt" => "Which activity focuses on post-delivery changes?",
      "choices" => [
        "A" => "Specification",
        "B" => "Design",
        "C" => "Validation",
        "D" => "Evolution"
      ],
      "answer" => "D"
    ],

    [
      "key" => "mcq_61",
      "prompt" => "Which process activity defines constraints?",
      "choices" => [
        "A" => "Specification",
        "B" => "Implementation",
        "C" => "Testing",
        "D" => "Maintenance"
      ],
      "answer" => "A"
    ],
    [
      "key" => "mcq_62",
      "prompt" => "Which activity turns requirements into code?",
      "choices" => [
        "A" => "Specification",
        "B" => "Design and implementation",
        "C" => "Validation",
        "D" => "Evolution"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_63",
      "prompt" => "Which process ensures software works correctly?",
      "choices" => [
        "A" => "Planning",
        "B" => "Validation",
        "C" => "Specification",
        "D" => "Evolution"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_64",
      "prompt" => "Which process handles changing requirements?",
      "choices" => [
        "A" => "Specification",
        "B" => "Validation",
        "C" => "Evolution",
        "D" => "Design"
      ],
      "answer" => "C"
    ],
    [
      "key" => "mcq_65",
      "prompt" => "Which process model is least flexible?",
      "choices" => [
        "A" => "Agile",
        "B" => "Incremental",
        "C" => "Spiral",
        "D" => "Waterfall"
      ],
      "answer" => "D"
    ],

    [
      "key" => "mcq_66",
      "prompt" => "Which process model emphasizes adaptability?",
      "choices" => [
        "A" => "Waterfall",
        "B" => "Plan-driven",
        "C" => "Agile",
        "D" => "Sequential"
      ],
      "answer" => "C"
    ],
    [
      "key" => "mcq_67",
      "prompt" => "Which process model emphasizes documentation?",
      "choices" => [
        "A" => "Agile",
        "B" => "Plan-driven",
        "C" => "Incremental",
        "D" => "Spiral"
      ],
      "answer" => "B"
    ],
    [
      "key" => "mcq_68",
      "prompt" => "Which process model emphasizes risk management?",
      "choices" => [
        "A" => "Waterfall",
        "B" => "Incremental",
        "C" => "Spiral",
        "D" => "Agile"
      ],
      "answer" => "C"
    ],
    [
      "key" => "mcq_69",
      "prompt" => "Which process model combines best practices from others?",
      "choices" => [
        "A" => "Waterfall",
        "B" => "Agile",
        "C" => "RUP",
        "D" => "Traditional"
      ],
      "answer" => "C"
    ],
    [
      "key" => "mcq_70",
      "prompt" => "Choosing the correct software process leads to project ____.",
      "choices" => [
        "A" => "failure",
        "B" => "success",
        "C" => "delay",
        "D" => "confusion"
      ],
      "answer" => "B"
    ]

  ];

  return ["mcq" => $mcq, "ident" => []];
}
