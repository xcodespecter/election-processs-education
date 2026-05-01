<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Process Guide</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="An interactive assistant to help you understand the election process, timelines, and stages clearly.">
    <meta name="keywords" content="Election, Voting, Timeline, Democracy, Guide, Assistant">
    
    <!-- Tailwind CSS (CDN for simplicity in Vanilla setup) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="antialiased overflow-x-hidden selection:bg-purple-500/30">

    <!-- Header Section -->
    <header class="glass sticky top-0 z-50 border-b border-slate-700/50">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-blue-500 flex items-center justify-center shadow-lg shadow-purple-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h1 class="text-2xl font-bold text-white tracking-wide">Election<span class="text-gradient">Guide</span></h1>
            </div>
            <div class="text-sm font-medium text-slate-300 flex items-center gap-2 bg-slate-800/50 px-4 py-2 rounded-full border border-slate-700">
                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span id="current-date">Loading date...</span>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-12">
        <!-- Hero Section -->
        <section class="text-center mb-16 relative">
            <!-- Decorative background blob -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-32 bg-purple-600/20 blur-[100px] rounded-full pointer-events-none"></div>
            
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">
                Understand the <br/>
                <span class="text-gradient">Election Process</span> Step-by-Step
            </h2>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto mb-8">
                Democracy works best when everyone participates. Explore the interactive timeline below to understand every critical stage of the election cycle, from registration to results.
            </p>

            <!-- Filters & Search -->
            <div class="glass p-4 rounded-2xl flex flex-col md:flex-row gap-4 max-w-3xl mx-auto border border-slate-700/50 shadow-xl shadow-black/20">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" id="search-input" placeholder="Search stages or guides..." 
                        class="w-full pl-10 pr-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all">
                </div>
                <div class="relative w-full md:w-64">
                    <select id="category-filter" class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl text-white appearance-none focus:outline-none focus:ring-2 focus:ring-purple-500 cursor-pointer">
                        <option value="all">All Categories</option>
                        <option value="pre-election">Pre-Election</option>
                        <option value="election day">Election Day</option>
                        <option value="post-election">Post-Election</option>
                        <option value="informational break">Informational Break</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>
        </section>

        <!-- Timeline Section -->
        <section class="max-w-4xl mx-auto">
            <div id="timeline-container" class="timeline-container">
                <!-- Javascript will inject timeline stages here -->
                <div class="flex justify-center p-10">
                    <svg class="animate-spin h-8 w-8 text-purple-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
            </div>
        </section>
    </main>

    <!-- Interactive Assistant Floating Widget -->
    <div class="fixed bottom-6 right-6 z-50">
        <!-- Assistant Panel -->
        <div id="assistant-panel" class="hidden mb-4 glass rounded-2xl w-80 shadow-2xl border border-purple-500/30 overflow-hidden flex flex-col origin-bottom-right transition-all">
            <div class="bg-gradient-to-r from-purple-600 to-blue-600 p-4 flex justify-between items-center">
                <div class="flex items-center gap-2 text-white font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    Election Assistant
                </div>
                <button id="close-assistant" class="text-white/80 hover:text-white hover:bg-white/10 rounded p-1 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div id="chat-messages" class="h-64 p-4 overflow-y-auto bg-slate-900/80 text-sm flex flex-col gap-3">
                <div class="flex justify-start">
                    <div class="bg-slate-800 text-slate-200 py-2 px-3 rounded-r-xl rounded-tl-xl inline-block max-w-[90%] border border-slate-700">
                        Hello! 👋 I'm here to help you navigate the election process. Ask me a question below.
                    </div>
                </div>
            </div>
            <div class="p-3 border-t border-slate-700/50 bg-slate-900 flex flex-wrap gap-2 justify-center">
                <button class="faq-btn text-xs bg-purple-500/20 hover:bg-purple-500/40 text-purple-300 border border-purple-500/50 rounded-full px-3 py-1 transition-colors">What is the first step?</button>
                <button class="faq-btn text-xs bg-blue-500/20 hover:bg-blue-500/40 text-blue-300 border border-blue-500/50 rounded-full px-3 py-1 transition-colors">Who can I contact?</button>
                <button class="faq-btn text-xs bg-yellow-500/20 hover:bg-yellow-500/40 text-yellow-300 border border-yellow-500/50 rounded-full px-3 py-1 transition-colors">What is the Break?</button>
            </div>
        </div>

        <!-- Toggle Button -->
        <button id="assistant-btn" class="btn-assistant ml-auto w-14 h-14 bg-gradient-to-r from-purple-600 to-blue-600 rounded-full shadow-lg shadow-purple-500/40 flex items-center justify-center text-white hover:scale-105 transition-transform">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
        </button>
    </div>

    <!-- Scripts -->
    <script src="assets/js/app.js"></script>
</body>
</html>
