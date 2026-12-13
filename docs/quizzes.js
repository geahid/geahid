// Original practice questions, not imported submissions or official assessments.
// [prompt, choices, zero-based answer, feedback]
const quizzes = [
  [
    "HTML & CSS",
    [
      [
        "Which element marks the main content of a page?",
        ["<nav>", "<main>", "<aside>"],
        1,
        "The main element identifies the primary content for readers and assistive tools.",
      ],
      [
        "How can a layout adapt to the width of a phone?",
        ["Use a media query", "Add a title tag", "Set every element to 1200px"],
        0,
        "A media query applies styles when conditions such as viewport width match.",
      ],
      [
        "What does alt text provide?",
        ["Image compression", "A CSS class", "A text alternative for an image"],
        2,
        "Meaningful images need an alternative that conveys the same information.",
      ],
    ],
  ],
  [
    "JavaScript",
    [
      [
        "Which array method keeps only passing students?",
        ["map", "join", "filter"],
        2,
        "filter returns the items that pass a test.",
      ],
      [
        "What is the value of 75 >= 75?",
        ["true", "false", "undefined"],
        0,
        "Greater than or equal includes the boundary value.",
      ],
      [
        "Which event fires as someone types into a search field?",
        ["submit", "input", "load"],
        1,
        "The input event fires when a user changes the field value.",
      ],
    ],
  ],
  [
    "PHP & forms",
    [
      [
        "Where does PHP normally execute?",
        ["On the server", "In CSS", "In the address bar"],
        0,
        "The server executes PHP and returns a response to the browser.",
      ],
      [
        "Where does PHP expose a standard POST form field?",
        ["$_GET", "$_POST", "$_FILES only"],
        1,
        "Ordinary POST form values are available in $_POST.",
      ],
      [
        "Which expression locates the directory of the current PHP file?",
        ["__LINE__", "$_POST", "__DIR__"],
        2,
        "__DIR__ lets includes work without depending on the working directory.",
      ],
    ],
  ],
  [
    "Databases",
    [
      [
        "Which SQL clause limits results to a specific owner?",
        ["WHERE", "ORDER BY", "GROUP BY"],
        0,
        "WHERE filters rows based on a condition.",
      ],
      [
        "Which key links a student to a user in another table?",
        ["A CSS selector", "A foreign key", "A PHP session"],
        1,
        "A foreign key references a key in the related table.",
      ],
      [
        "What can make an owner-based lookup faster?",
        [
          "Loading all rows first",
          "Repeating the query",
          "Indexing the owner column",
        ],
        2,
        "An index can reduce how many entries the database needs to examine.",
      ],
    ],
  ],
  [
    "APIs & security",
    [
      [
        "Which response means a record was not found?",
        ["200", "404", "201"],
        1,
        "HTTP 404 means the requested resource was not found.",
      ],
      [
        "Where should private database configuration live?",
        [
          "In public JavaScript",
          "In a public repository",
          "Outside the web root and version control",
        ],
        2,
        "Keep credentials out of files visitors can retrieve.",
      ],
      [
        "How should data values be passed to a SQL statement?",
        ["Bound parameters", "String concatenation", "CSS properties"],
        0,
        "Prepared statements separate data values from SQL structure.",
      ],
    ],
  ],
  [
    "Deployment & SEO",
    [
      [
        "Which image normally should not be lazy-loaded?",
        ["A footer logo", "An offscreen thumbnail", "The main hero image"],
        2,
        "Delaying a prominent first-screen image can worsen loading time.",
      ],
      [
        "Which metric measures unexpected layout shifts?",
        ["LCP", "CLS", "HTTP"],
        1,
        "Cumulative Layout Shift measures visual stability.",
      ],
      [
        "How should a production PHP warning be handled?",
        [
          "Log privately without displaying details",
          "Display a full stack trace",
          "Print the database config",
        ],
        0,
        "Private logging supports diagnosis without exposing internal details.",
      ],
    ],
  ],
];
