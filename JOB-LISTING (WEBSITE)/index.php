<?php
$listings = [
    [
        'id' => 1,
        'title' => 'Web Developer',
        'description' => 'Build and maintain modern websites',
        'salary' => 40000,
        'location' => 'Bahay ni Kuya',
        'tags' => ['Ruby', 'JavaScript', 'CSS']
    ],
    [
        'id' => 2,
        'title' => 'UI/UX Designer',
        'description' => 'Design clean and user-friendly interfaces',
        'salary' => 35000,
        'location' => 'Bahay ni Harold',
        'tags' => ['Figma', 'UX', 'UI']
    ],
    [
        'id' => 3,
        'title' => 'Data Analyst',
        'description' => 'Analyze and interpret complex data sets',
        'salary' => 45000,
        'location' => 'Bahay ni Nestor',
        'tags' => ['SQL', 'Python', 'Excel']
    ],
    [
        'id' => 4,
        'title' => 'DevOps Engineer',
        'description' => 'Manage and optimize deployment pipelines',
        'salary' => 50000,
        'location' => 'Bahay ni Joseph',
        'tags' => ['Docker', 'CI/CD', 'AWS']
    ],
    [
        'id' => 5,
        'title' => 'Backend Developer',
        'description' => 'Develop and maintain server-side logic',
        'salary' => 48000,
        'location' => 'Bahay ni Juko',
        'tags' => ['PHP', 'Node.js', 'MySQL']
    ]
];

$formatSalary = fn($salary) => number_format($salary);

class BankAccount
{
    public $owner;
    public $bal;
    public function __construct($owner, $bal)
    {
        $this->owner = $owner;
        $this->bal = $bal;
    }
}

$accounts = [
    new BankAccount("Harold", 670000),
    new BankAccount("Patrick", 150000),
    new BankAccount("Lush", 150000),
    new BankAccount("Maxitong", 150000)
];

$search = $_GET['search'] ?? '';
$filteredListings = array_filter($listings, function ($job) use ($search) {
    return stripos($job['title'], $search) !== false;
});
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>FindJobs | Premium Job Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>

</head>

<body class="bg-slate-50 text-slate-800">

    <header class="bg-slate-900 text-white sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <h1 class="text-2xl font-bold tracking-wide">
                <span class="text-orange-500">Find</span>Jobs
            </h1>

            <nav class="hidden md:flex space-x-8 text-sm font-medium">
                <a href="#" class="hover:text-orange-500 transition">Home</a>
                <a href="#jobs" class="hover:text-orange-500 transition">Jobs</a>
                <a href="#categories" class="hover:text-orange-500 transition">Categories</a>
                <a href="#contact" class="hover:text-orange-500 transition">Contact</a>
            </nav>

            <button class="bg-orange-500 hover:bg-orange-600 px-5 py-2 rounded-full text-sm font-semibold transition">
                Post a Job
            </button>

        </div>
    </header>


<section class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white overflow-hidden">

 
    <div class="absolute top-0 left-0 w-96 h-96 bg-orange-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-orange-500/10 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-6 py-32 grid md:grid-cols-2 gap-16 items-center">

     
        <div class="text-center md:text-left">

            <h2 class="text-5xl md:text-6xl font-bold leading-tight mb-6">
                Find Your <span class="text-orange-500">Dream Career</span> Today
            </h2>

            <p class="text-slate-300 mb-10 text-lg">
                Discover thousands of job opportunities from top companies. 
                Your next professional journey starts here.
            </p>

            <form method="GET" 
                  class="bg-white/10 backdrop-blur-md p-4 rounded-2xl flex flex-col md:flex-row gap-4 shadow-2xl">

                <input type="text" name="search"
                    value="<?= htmlspecialchars($search) ?>"
                    placeholder="Search job title..."
                    class="flex-1 px-6 py-4 rounded-xl text-slate-800 focus:outline-none">

                <input type="number" name="minSalary"
                    value="<?= htmlspecialchars($minSalary) ?>"
                    placeholder="Minimum Salary"
                    class="px-6 py-4 rounded-xl text-slate-800 focus:outline-none">

                <button class="bg-orange-500 hover:bg-orange-600 px-8 py-4 rounded-xl font-semibold transition shadow-lg">
                    Search
                </button>

            </form>

            <div class="mt-6 flex flex-wrap gap-3 text-sm justify-center md:justify-start">
                <span class="text-slate-400">Popular:</span>
                <span class="bg-slate-800 px-3 py-1 rounded-full hover:bg-orange-500 cursor-pointer transition">Developer</span>
                <span class="bg-slate-800 px-3 py-1 rounded-full hover:bg-orange-500 cursor-pointer transition">Designer</span>
                <span class="bg-slate-800 px-3 py-1 rounded-full hover:bg-orange-500 cursor-pointer transition">Marketing</span>
            </div>

        </div>

    

    </div>


    <div class="relative bg-slate-800 py-10">
        <div class="max-w-5xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 text-center text-white gap-6">

            <div>
                <h4 class="text-3xl font-bold text-orange-500">1,200+</h4>
                <p class="text-sm text-slate-400">Active Jobs</p>
            </div>

            <div>
                <h4 class="text-3xl font-bold text-orange-500">850+</h4>
                <p class="text-sm text-slate-400">Companies</p>
            </div>

            <div>
                <h4 class="text-3xl font-bold text-orange-500">15k+</h4>
                <p class="text-sm text-slate-400">Job Seekers</p>
            </div>

            <div>
                <h4 class="text-3xl font-bold text-orange-500">98%</h4>
                <p class="text-sm text-slate-400">Success Rate</p>
            </div>

        </div>
    </div>

</section>


<section id="categories" class="py-28 bg-white">

    <div class="max-w-7xl mx-auto px-6 text-center">

        <h3 class="text-4xl font-bold mb-4">Explore Categories</h3>
        <p class="text-slate-500 mb-16 max-w-2xl mx-auto">
            Browse jobs by category and discover opportunities that match your skills and interests.
        </p>

        <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-10">

            <?php
            $categories = [
                ["name" => "Web Design", "icon" => "🎨", "count" => 12],
                ["name" => "Web Development", "icon" => "💻", "count" => 24],
                ["name" => "Marketing", "icon" => "📢", "count" => 18],
                ["name" => "Data Entry", "icon" => "📊", "count" => 9],
                ["name" => "Software Engineer", "icon" => "⚙️", "count" => 30],
                ["name" => "Graphic Designer", "icon" => "🖌️", "count" => 15],
            ];

            foreach ($categories as $cat): ?>

                <div class="group bg-slate-50 p-10 rounded-3xl border border-slate-100 
                            hover:border-orange-500 hover:shadow-2xl 
                            hover:-translate-y-3 transition duration-300 cursor-pointer">


                    <div class="text-5xl mb-6 
                                group-hover:scale-110 
                                transition duration-300">
                        <?= $cat['icon'] ?>
                    </div>

                    <p class="font-semibold text-lg mb-2">
                        <?= $cat['name'] ?>
                    </p>

                    <p class="text-sm text-slate-500 group-hover:text-orange-500 transition">
                        <?= $cat['count'] ?> Jobs Available
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<section id="jobs" class="py-28 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6">


        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-16 gap-6">
            <div>
                <h3 class="text-4xl font-bold">Featured Opportunities</h3>
                <p class="text-slate-500 mt-2">Explore jobs tailored to your skills and experience.</p>
            </div>

            <span class="bg-orange-500 text-white px-6 py-3 rounded-full text-sm shadow-lg font-semibold">
                <?= count($filteredListings) ?> Jobs Available
            </span>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

            <?php if (count($filteredListings) > 0): ?>
                <?php foreach ($filteredListings as $job): ?>
                    <?php 
                        $level = $job['salary'] >= 50000 ? 'Senior' : ($job['salary'] >= 45000 ? 'Mid' : 'Junior');
                        $type = $job['salary'] >= 50000 ? 'Full-Time' : 'Contract';
                    ?>

                    <div class="bg-white p-8 rounded-3xl shadow-md hover:shadow-2xl hover:-translate-y-3 transition duration-300 border border-slate-100 group">

                        <div class="flex justify-between items-start mb-6">

                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-slate-200 rounded-xl flex items-center justify-center text-slate-500 font-bold">
                                    <?= strtoupper(substr($job['title'], 0, 1)) ?>
                                </div>

                                <div>
                                    <h4 class="text-lg font-bold group-hover:text-orange-500 transition">
                                        <?= $job['title'] ?>
                                    </h4>
                                    <p class="text-xs text-slate-400"><?= $job['location'] ?></p>
                                </div>
                            </div>

                            <span class="text-xs px-4 py-1 rounded-full font-semibold
                                <?= $level == 'Senior' ? 'bg-red-100 text-red-600' :
                                    ($level == 'Mid' ? 'bg-yellow-100 text-yellow-600' :
                                    'bg-green-100 text-green-600') ?>">
                                <?= $level ?>
                            </span>
                        </div>

                        <p class="text-slate-500 text-sm mb-6 line-clamp-3">
                            <?= $job['description'] ?>
                        </p>

                        <div class="flex justify-between items-center mb-6">
                            <p class="font-bold text-orange-500 text-lg">
                                $<?= number_format($job['salary']) ?>
                            </p>

                            <span class="text-xs bg-slate-100 px-3 py-1 rounded-full">
                                <?= $type ?>
                            </span>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-6">
                            <?php foreach ($job['tags'] as $tag): ?>
                                <span class="text-xs bg-orange-100 text-orange-600 px-3 py-1 rounded-full">
                                    <?= $tag ?>
                                </span>
                            <?php endforeach; ?>
                        </div>

                        <button onclick="alert('Application submitted!')"
                            class="w-full bg-slate-900 text-white py-3 rounded-xl hover:bg-orange-500 transition font-semibold shadow-md">
                            Apply Now
                        </button>

                    </div>

                <?php endforeach; ?>
            <?php else: ?>

                <div class="col-span-3 text-center py-20">
                    <h4 class="text-2xl font-bold mb-4">No Jobs Found</h4>
                    <p class="text-slate-500">Try adjusting your search filters.</p>
                </div>

            <?php endif; ?>

        </div>
    </div>
</section>


<section class="py-28 bg-slate-50 text-center">

    <div class="max-w-7xl mx-auto px-6">

        <h3 class="text-4xl font-bold mb-4">What Our Clients Say</h3>
        <p class="text-slate-500 mb-16 max-w-2xl mx-auto">
            Hear from professionals who successfully landed their dream careers using FindJobs.
        </p>

        <div class="grid md:grid-cols-3 gap-10">

            <?php
            $testimonials = [
                [
                    "name" => "Dexter Morgan",
                    "role" => "Frontend Developer",
                    "image" => "https://i.pravatar.cc/150?img=12"
                ],
                [
                    "name" => "Walter White",
                    "role" => "Data Analyst",
                    "image" => "https://i.pravatar.cc/150?img=32"
                ],
                [
                    "name" => "Phil Dunphy",
                    "role" => "Marketing Manager",
                    "image" => "https://i.pravatar.cc/150?img=15"
                ]
            ];

            foreach ($testimonials as $t): ?>

                <div class="bg-white p-10 rounded-3xl shadow-md hover:shadow-2xl hover:-translate-y-3 transition duration-300 relative">

                    <div class="absolute -top-6 left-8 bg-orange-500 text-white w-12 h-12 rounded-full flex items-center justify-center text-xl shadow-lg">
                        “
                    </div>

                    <div class="flex justify-center mb-6 mt-6">
                        <img src="<?= $t['image'] ?>" 
                             class="w-20 h-20 rounded-full object-cover border-4 border-orange-500 shadow-md">
                    </div>

                    <p class="text-slate-600 mb-6 leading-relaxed">
                        FindJobs provided a seamless job-hunting experience. 
                        The platform is intuitive, professional, and helped me secure 
                        the perfect opportunity in just weeks.
                    </p>

                    <div class="flex justify-center mb-4 text-orange-500 text-lg">
                        ★ ★ ★ ★ ★
                    </div>

                    <h4 class="font-bold text-lg"><?= $t['name'] ?></h4>
                    <p class="text-sm text-slate-500"><?= $t['role'] ?></p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section class="py-28 bg-gradient-to-br from-slate-900 to-slate-800 text-white">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center mb-16">
            <div>
                <h3 class="text-4xl font-bold">User Bank Accounts</h3>
                <p class="text-slate-400 mt-2">Overview of registered user financial accounts</p>
            </div>

            <span class="bg-orange-500 px-6 py-3 rounded-full text-sm font-semibold shadow-lg">
                <?= count($accounts) ?> Accounts
            </span>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

            <?php if(count($accounts) > 0): ?>
                <?php foreach ($accounts as $acc): ?>

                    <?php 
                        if($acc->bal >= 50000){
                            $status = "High Balance";
                            $color = "text-green-400 bg-green-500/20";
                        } elseif($acc->bal >= 20000){
                            $status = "Funded Account";
                            $color = "text-yellow-400 bg-yellow-500/20";
                        } else {
                            $status = "Low Balance";
                            $color = "text-red-400 bg-red-500/20";
                        }
                    ?>

                    <div class="relative bg-slate-800/70 backdrop-blur-lg p-8 rounded-3xl shadow-2xl hover:-translate-y-3 transition duration-300 border border-slate-700">

                        <p class="text-slate-400 text-xs tracking-widest mb-4">
                            **** **** **** <?= rand(1000,9999) ?>
                        </p>

                        <h4 class="text-xl font-semibold mb-6">
                            <?= $acc->owner ?>
                        </h4>

                        <p class="text-slate-400 text-sm">Current Balance</p>
                        <h3 class="text-3xl font-bold text-orange-500 mb-6">
                            $<?= number_format($acc->bal) ?>
                        </h3>

                        <span class="text-xs px-4 py-1 rounded-full font-semibold <?= $color ?>">
                            <?= $status ?>
                        </span>

                    </div>

                <?php endforeach; ?>
            <?php else: ?>

                <div class="col-span-3 text-center py-20">
                    <h4 class="text-2xl font-bold mb-4">No Accounts Available</h4>
                    <p class="text-slate-400">No bank records found in the system.</p>
                </div>

            <?php endif; ?>

        </div>
    </div>
</section>

<section id="contact" class="py-28 bg-slate-50">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

        <!-- LEFT INFO PANEL -->
        <div>
            <h3 class="text-4xl font-bold mb-6">Get In Touch</h3>
            <p class="text-slate-500 mb-8">
                Have questions about job applications or account services? 
                Our team is ready to assist you.
            </p>

            <div class="space-y-4 text-slate-600">
                <p> 123 Cabanatuan City, Nueva Ecija</p>
                <p> +63 (677) 567-867</p>
                <p> haroldvaldezt@jobportal.com</p>
            </div>
        </div>


        <form class="bg-white p-10 rounded-3xl shadow-2xl space-y-6">

            <div class="grid md:grid-cols-2 gap-6">
                <input type="text" placeholder="First Name"
                    class="border border-slate-200 p-4 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">

                <input type="text" placeholder="Last Name"
                    class="border border-slate-200 p-4 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">
            </div>

            <input type="email" placeholder="Email Address"
                class="border border-slate-200 p-4 rounded-xl w-full focus:ring-2 focus:ring-orange-500 outline-none">

            <textarea placeholder="Message"
                class="border border-slate-200 p-4 rounded-xl w-full h-32 focus:ring-2 focus:ring-orange-500 outline-none"></textarea>

            <button
                class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl font-semibold transition shadow-lg">
                Send Message
            </button>

        </form>

    </div>
</section>


<footer class="bg-slate-900 text-slate-400 pt-20 pb-10">

<div class="max-w-7xl mx-auto px-6">

    <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-12 mb-16">

        <div class="lg:col-span-2">
            <h2 class="text-3xl font-bold text-white mb-4">
                <span class="text-orange-500">Find</span>Jobs
            </h2>
            <p class="text-slate-400 text-sm leading-relaxed mb-6">
                FindJobs is a modern job portal connecting talented professionals 
                with top companies worldwide. We help you discover opportunities 
                that match your passion and expertise.
            </p>


            <div class="flex space-x-4">
                <a href="#" class="w-10 h-10 flex items-center justify-center bg-slate-800 rounded-full hover:bg-orange-500 transition">
                    <span class="text-sm">H</span>
                </a>
                <a href="#" class="w-10 h-10 flex items-center justify-center bg-slate-800 rounded-full hover:bg-orange-500 transition">
                    <span class="text-sm">O</span>
                </a>
                <a href="#" class="w-10 h-10 flex items-center justify-center bg-slate-800 rounded-full hover:bg-orange-500 transition">
                    <span class="text-sm">V</span>
                </a>
            </div>
        </div>

        <div>
            <h4 class="text-white font-semibold mb-6">Company</h4>
            <ul class="space-y-3 text-sm">
                <li><a href="#" class="hover:text-orange-500 transition">About Us</a></li>
                <li><a href="#" class="hover:text-orange-500 transition">Careers</a></li>
                <li><a href="#" class="hover:text-orange-500 transition">Blog</a></li>
                <li><a href="#" class="hover:text-orange-500 transition">Testimonials</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-white font-semibold mb-6">Resources</h4>
            <ul class="space-y-3 text-sm">
                <li><a href="#" class="hover:text-orange-500 transition">Help Center</a></li>
                <li><a href="#" class="hover:text-orange-500 transition">Privacy Policy</a></li>
                <li><a href="#" class="hover:text-orange-500 transition">Terms & Conditions</a></li>
                <li><a href="#" class="hover:text-orange-500 transition">FAQ</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-white font-semibold mb-6">Newsletter</h4>
            <p class="text-sm mb-4">
                Subscribe to get the latest job updates.
            </p>

            <form class="flex">
                <input type="email" placeholder="Your email"
                    class="w-full px-4 py-2 rounded-l-lg bg-slate-800 border border-slate-700 focus:outline-none focus:border-orange-500 text-sm">
                <button class="bg-orange-500 hover:bg-orange-600 px-4 rounded-r-lg transition text-sm font-semibold">
                    Join
                </button>
            </form>
        </div>

    </div>


    <div class="border-t border-slate-700 pt-8 flex flex-col md:flex-row justify-between items-center text-sm">

        <p>
            © <?= date('Y') ?> FindJobs. All rights reserved.
        </p>

        <div class="flex space-x-6 mt-4 md:mt-0">
            <a href="#" class="hover:text-orange-500 transition">Privacy</a>
            <a href="#" class="hover:text-orange-500 transition">Terms</a>
            <a href="#" class="hover:text-orange-500 transition">Cookies</a>
        </div>

    </div>

</div>

</footer>
</body>

</html>