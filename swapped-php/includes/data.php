<?php
/* ------------------------------------------------------------------
   SWAPPED site data (PHP arrays). Edit text here, not inside the pages.
   ------------------------------------------------------------------ */

$TITLES = [
    'home'       => 'SWAPPED | Netflix Animated Movie',
    'about'      => 'About | SWAPPED',
    'characters' => 'Characters | SWAPPED',
    'trailer'    => 'Trailer | SWAPPED',
    'gallery'    => 'Gallery | SWAPPED',
    'info'       => 'Movie Info | SWAPPED',
    'journal'    => 'Journal | SWAPPED',
];

$NAV = [
    'home'       => 'Home',
    'about'      => 'About',
    'characters' => 'Characters',
    'trailer'    => 'Trailer',
    'gallery'    => 'Gallery',
    'info'       => 'Movie Info',
    'journal'    => 'Journal',
];

/* Character cards + popups (text may contain safe HTML entities) */
$CHARS = [
    'ollie' => [
        'name' => 'Ollie', 'voice' => 'Voiced by Michael B. Jordan', 'tag' => 'Pookoo',
        'card' => 'A curious, inventive young Pookoo who lives in a flooded valley of animal-plant hybrids &mdash; and keeps away from his sworn enemy, Ivy.',
        'text' => [
            'Ollie is an inventive young Pookoo &mdash; one of a race of sloth-like creatures living in a flooded valley populated by animal-plant hybrids.',
            'He is curious about the other creatures of the valley, despite the warnings of his parents and grandmother. When a magical pod changes his life, he is thrown into a wild journey alongside his sworn enemy, Ivy.',
        ],
    ],
    'ivy' => [
        'name' => 'Ivy', 'voice' => 'Voiced by Juno Temple', 'tag' => 'Javan',
        'card' => 'A bird-like Javan and Ollie&rsquo;s sworn enemy &mdash; until a magical pod puts her in his body. She has two sisters, Violet and Lily.',
        'text' => [
            'Ivy is a bird-like Javan &mdash; majestic, proud, and Ollie&rsquo;s sworn enemy.',
            'She has two sisters, Violet and Lily. When a magical pod swaps her body with Ollie&rsquo;s, the two have to set their differences aside to survive the dangers of the valley.',
        ],
    ],
    'violet' => [
        'name' => 'Violet', 'voice' => 'Voiced by Ambika Mod', 'tag' => 'Javan',
        'card' => 'Ivy&rsquo;s outspoken middle sister, a Javan bird who often clashes with Ivy&rsquo;s bossiness while deeply caring for her family.',
        'text' => [
            'Violet is Ivy&rsquo;s outspoken middle sister, a Javan bird who isn&rsquo;t afraid to speak her mind.',
            'She often clashes with Ivy&rsquo;s bossiness, but she cares deeply about her family.',
        ],
    ],
    'lily' => [
        'name' => 'Lily', 'voice' => 'Voiced by Lolly Adefope', 'tag' => 'Javan',
        'card' => 'The sweet and friendly youngest sister of Ivy and Violet, who brings warmth and optimism to the Javan flock.',
        'text' => [
            'Lily is the sweet and friendly youngest sister of Ivy and Violet.',
            'She brings warmth and optimism to the Javan flock.',
        ],
    ],
    'lodd' => [
        'name' => 'Lodd', 'voice' => 'Voiced by Nate Torrence', 'tag' => 'Pookoo',
        'card' => 'A loyal Pookoo and close friend of Ollie who helps navigate life and danger in the flooded valley.',
        'text' => [
            'Lodd is a loyal Pookoo and a close friend of Ollie.',
            'He helps Ollie navigate life and danger in the flooded valley.',
        ],
    ],
    'caloo' => [
        'name' => 'Caloo', 'voice' => 'Voiced by Cedric the Entertainer', 'tag' => 'Pookoo',
        'card' => 'Ollie&rsquo;s father, a Pookoo who lives on Pookoo Island and has his own ideas about the other creatures of the valley.',
        'text' => [
            'Caloo is Ollie&rsquo;s father, a Pookoo who lives on Pookoo Island.',
            'He has his own firm ideas about the other creatures of the valley &mdash; ideas that Ollie&rsquo;s adventure will challenge.',
        ],
    ],
    'calli' => [
        'name' => 'Calli', 'voice' => 'Voiced by Justina Machado', 'tag' => 'Valley resident',
        'card' => 'Another resident of the valley, part of the film&rsquo;s ensemble voice cast.',
        'text' => [
            'Calli is a resident of the valley and part of the film&rsquo;s ensemble voice cast, alongside Ambika Mod, Lolly Adefope and Tracy Morgan.',
        ],
    ],
    'boogle' => [
        'name' => 'Boogle', 'voice' => 'Voiced by Tracy Morgan', 'tag' => 'Fish',
        'card' => 'An amiable, absent-minded fish who knows where the valley&rsquo;s magical pods can be found.',
        'text' => [
            'Boogle is an amiable but absent-minded fish who knows where the valley&rsquo;s magical pods can be found.',
            'He meets Ollie on his journey and tells him about a pod on a nearby dead Dzo &mdash; and, later, another by the Great Waterfall.',
        ],
        'spoiler_img' => 'images/firewolf.jpg',
        'spoiler_label' => 'The Firewolf',
        'spoiler' => '<strong>Spoiler:</strong> Boogle is secretly the <strong>Firewolf</strong>, a former Treewolf who divided the valley years ago after feeling rejected and shunned by the other species. The Dzo transformed him into a fish to stop him &mdash; and he is the film&rsquo;s villain.',
    ],
];

/* Gallery (file, alt text, label shown when the picture is missing) */
$GALLERY = [
    ['images/gallery-1.jpg', 'Glowing magical pods in the valley', 'Magical pods'],
    ['images/gallery-2.jpg', 'River scene', 'River scene'],
    ['images/gallery-3.jpg', 'Ollie and Ivy', 'Ollie and Ivy'],
    ['images/gallery-4.jpg', 'Movie screenshot', 'Screenshot'],
    ['images/gallery-5.jpg', 'Character image', 'Character'],
    ['images/gallery-6.jpg', 'Promotional image', 'Promo'],
];

/* ------------------------- JOURNAL DATA ------------------------- */

$CH = [
    'ollie'   => ['name' => 'Ollie',   'tag' => 'The Curious Inventor',      'blurb' => 'Curious, inventive and always looking beyond the familiar. Like Ollie, you are drawn to new places and big ideas, and when something goes wrong you try to put it right.'],
    'ivy'     => ['name' => 'Ivy',     'tag' => 'The Bold Flock Leader',     'blurb' => 'Bold, confident and a natural leader — maybe a little bossy! Like Ivy, you look out for your flock and step up when the people you care about need you.'],
    'boogle'  => ['name' => 'Boogle',  'tag' => 'The Easygoing Friend',      'blurb' => 'Friendly, easygoing and wonderfully absent-minded. Like Boogle, you are amiable with everyone you meet, and you keep life light even when things get strange.'],
    'violet'  => ['name' => 'Violet',  'tag' => 'The Honest Sister',         'blurb' => 'Outspoken, honest and fiercely loyal. Like Violet, you say what you really think — even if it causes a clash — because you care deeply about the people around you.'],
    'grandma' => ['name' => 'Grandma', 'tag' => 'The Wise Storyteller',      'blurb' => 'Wise, warm and a keeper of stories. Like Ollie’s grandmother, you share old tales and gentle warnings, helping the people you love understand where they come from.'],
    'lily'    => ['name' => 'Lily',    'tag' => 'The Warm-Hearted Optimist', 'blurb' => 'Sweet, friendly and full of optimism. Like Lily, you bring warmth to every flock you are part of.'],
    'lodd'    => ['name' => 'Lodd',    'tag' => 'The Loyal Friend',          'blurb' => 'Loyal, dependable and always there. Like Lodd, you are the friend who helps others navigate life and danger.'],
    'caloo'   => ['name' => 'Caloo',   'tag' => 'The Pookoo Father',         'blurb' => 'Ollie’s father, a Pookoo from Pookoo Island with firm ideas about the other creatures of the valley.'],
];
$QUIZ_CHARS = ['ollie', 'ivy', 'violet', 'boogle', 'grandma'];
$PICK_CHARS = ['ollie', 'ivy', 'violet', 'lily', 'lodd', 'caloo', 'boogle', 'grandma'];

/* answer order is the same in every question: a = Ollie, b = Ivy, c = Violet, d = Boogle, e = Grandma */
$QUIZ = [
    ['q' => 'It’s a free day in the valley. What sounds best?', 'a' => [
        ['t' => 'Sneak off and explore somewhere nobody has been', 's' => ['ollie' => 2, 'boogle' => 1]],
        ['t' => 'Gather everyone and plan out the whole day', 's' => ['ivy' => 2, 'violet' => 1]],
        ['t' => 'Hang out with my people and talk about everything', 's' => ['violet' => 2, 'ivy' => 1]],
        ['t' => 'Float around, snack, and lose track of time', 's' => ['boogle' => 2, 'ollie' => 1]],
        ['t' => 'Sit with family and swap old stories', 's' => ['grandma' => 2, 'violet' => 1]]]],
    ['q' => 'A friend disagrees with you. What do you do?', 'a' => [
        ['t' => 'Get curious about why they see it differently', 's' => ['ollie' => 2, 'grandma' => 1]],
        ['t' => 'Explain my side clearly — I’m usually right', 's' => ['ivy' => 2]],
        ['t' => 'Say exactly what I think, then make up quickly', 's' => ['violet' => 2, 'ivy' => 1]],
        ['t' => 'Laugh it off — we’ll sort it out eventually', 's' => ['boogle' => 2, 'ollie' => 1]],
        ['t' => 'Calmly share a story that shows both sides', 's' => ['grandma' => 2, 'violet' => 1]]]],
    ['q' => 'In a group project, you are the…', 'a' => [
        ['t' => 'Idea person who wants to try something new', 's' => ['ollie' => 2]],
        ['t' => 'Leader who hands out the tasks', 's' => ['ivy' => 2, 'violet' => 1]],
        ['t' => 'Honest critic who always speaks up', 's' => ['violet' => 2, 'grandma' => 1]],
        ['t' => 'Cheerful glue who keeps everyone’s spirits up', 's' => ['boogle' => 2, 'ollie' => 1]],
        ['t' => 'Wise one who remembers what worked before', 's' => ['grandma' => 2, 'ivy' => 1]]]],
    ['q' => 'Something goes wrong unexpectedly. Your first reaction?', 'a' => [
        ['t' => 'Try a clever fix right away', 's' => ['ollie' => 2, 'ivy' => 1]],
        ['t' => 'Take charge and tell everyone what to do', 's' => ['ivy' => 2]],
        ['t' => 'Speak up about what went wrong', 's' => ['violet' => 2]],
        ['t' => 'Forget what I was doing and wander off', 's' => ['boogle' => 2]],
        ['t' => 'Stay calm — we’ve been through worse', 's' => ['grandma' => 2, 'boogle' => 1]]]],
    ['q' => 'Your friends would describe you as…', 'a' => [
        ['t' => 'Curious and inventive', 's' => ['ollie' => 2]],
        ['t' => 'Confident and a little bossy', 's' => ['ivy' => 2, 'violet' => 1]],
        ['t' => 'Direct and fiercely loyal', 's' => ['violet' => 2, 'grandma' => 1]],
        ['t' => 'Easygoing and a bit absent-minded', 's' => ['boogle' => 2, 'ollie' => 1]],
        ['t' => 'Caring and wise', 's' => ['grandma' => 2, 'violet' => 1]]]],
    ['q' => 'Which advice do you give most often?', 'a' => [
        ['t' => '“Try it — you’ll never know unless you look!”', 's' => ['ollie' => 2]],
        ['t' => '“Stick together and follow the plan.”', 's' => ['ivy' => 2, 'grandma' => 1]],
        ['t' => '“Be honest — it’s better for everyone.”', 's' => ['violet' => 2]],
        ['t' => '“Relax, it’ll work out. Want a snack?”', 's' => ['boogle' => 2]],
        ['t' => '“Be careful, and remember where you come from.”', 's' => ['grandma' => 2, 'ivy' => 1]]]],
    ['q' => 'What matters most to you?', 'a' => [
        ['t' => 'Discovering something new', 's' => ['ollie' => 2, 'boogle' => 1]],
        ['t' => 'Protecting the people I’m responsible for', 's' => ['ivy' => 2, 'grandma' => 1]],
        ['t' => 'Family — even when we argue', 's' => ['violet' => 2, 'grandma' => 1]],
        ['t' => 'Good friends and good times', 's' => ['boogle' => 2, 'violet' => 1]],
        ['t' => 'Keeping traditions and stories alive', 's' => ['grandma' => 2, 'ollie' => 1]]]],
];

$MOODS = [
    'happy'     => ['e' => '😊', 'l' => 'Happy'],
    'curious'   => ['e' => '🤔', 'l' => 'Curious'],
    'nostalgic' => ['e' => '🥹', 'l' => 'Nostalgic'],
    'inspired'  => ['e' => '✨', 'l' => 'Inspired'],
    'confused'  => ['e' => '😕', 'l' => 'Confused'],
    'excited'   => ['e' => '😄', 'l' => 'Excited'],
    'peaceful'  => ['e' => '😌', 'l' => 'Peaceful'],
    'sad'       => ['e' => '😢', 'l' => 'Sad'],
];
