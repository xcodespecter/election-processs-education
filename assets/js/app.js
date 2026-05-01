document.addEventListener('DOMContentLoaded', () => {
    const timelineContainer = document.getElementById('timeline-container');
    const searchInput = document.getElementById('search-input');
    const categoryFilter = document.getElementById('category-filter');
    const currentDateEl = document.getElementById('current-date');
    
    // Assistant UI Elements
    const assistantBtn = document.getElementById('assistant-btn');
    const assistantPanel = document.getElementById('assistant-panel');
    const closeAssistantBtn = document.getElementById('close-assistant');
    
    // Set current date
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    currentDateEl.textContent = new Date().toLocaleDateString('en-US', options);

    // Fetch and render stages
    async function fetchStages() {
        const searchTerm = searchInput.value;
        const category = categoryFilter.value;
        
        try {
            const response = await fetch(`api/stages.php?search=${encodeURIComponent(searchTerm)}&category=${encodeURIComponent(category)}`);
            const data = await response.json();
            renderTimeline(data);
        } catch (error) {
            console.error('Error fetching stages:', error);
            timelineContainer.innerHTML = '<div class="p-4 text-red-400 glass rounded-xl text-center">Failed to load election stages. Please ensure the PHP server is running.</div>';
        }
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleString('en-US', { 
            month: 'short', 
            day: 'numeric', 
            hour: '2-digit', 
            minute: '2-digit' 
        });
    }

    function getBadgeClass(category) {
        const normalized = category.toLowerCase().replace(' ', '-');
        return `badge-${normalized}`;
    }

    function renderTimeline(stages) {
        timelineContainer.innerHTML = '';
        
        if (stages.length === 0) {
            timelineContainer.innerHTML = '<div class="p-8 text-center text-slate-400 glass rounded-xl">No stages found matching your criteria.</div>';
            return;
        }

        stages.forEach((stage, index) => {
            // Stagger animation delay
            const delay = index * 0.1;
            
            const stageEl = document.createElement('div');
            stageEl.className = 'relative mb-10 pl-6 animate-fade-in';
            stageEl.style.animationDelay = `${delay}s`;
            stageEl.style.opacity = '0'; // For animation to work properly

            let guidesHtml = '';
            if (stage.guides && stage.guides.length > 0) {
                guidesHtml = `
                    <div class="mt-4 pt-4 border-t border-slate-700/50">
                        <h4 class="text-sm font-semibold text-slate-300 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Guides & Officials
                        </h4>
                        <div class="flex flex-wrap gap-3">
                            ${stage.guides.map(guide => `
                                <a href="${guide.linkedin}" target="_blank" class="flex items-center gap-2 bg-slate-800/50 hover:bg-slate-700/50 transition-colors rounded-lg p-2 border border-slate-700 text-xs text-slate-200">
                                    <div class="w-6 h-6 rounded-full bg-gradient-to-r from-purple-500 to-blue-500 flex items-center justify-center text-white font-bold">
                                        ${guide.first_name.charAt(0)}${guide.last_name.charAt(0)}
                                    </div>
                                    <div>
                                        <div class="font-semibold">${guide.first_name} ${guide.last_name}</div>
                                        <div class="text-slate-400 text-[10px]">${guide.role}</div>
                                    </div>
                                </a>
                            `).join('')}
                        </div>
                    </div>
                `;
            }

            const durationClass = stage.category === 'Informational Break' ? 'border-yellow-500/50' : 'border-slate-700/50';

            stageEl.innerHTML = `
                <div class="timeline-node"></div>
                <div class="glass rounded-xl p-6 timeline-card border ${durationClass}">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 mb-3">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-2 ${getBadgeClass(stage.category)}">
                                ${stage.category}
                            </span>
                            <h3 class="text-xl font-bold text-white">${stage.title}</h3>
                        </div>
                        <div class="text-sm text-slate-400 flex flex-col items-start md:items-end bg-slate-900/50 rounded-lg p-2 border border-slate-800">
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span>Start: ${formatDate(stage.start_date)}</span>
                            </div>
                            <div class="flex items-center gap-1 mt-1">
                                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>End: ${formatDate(stage.end_date)}</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-slate-300 text-sm leading-relaxed">${stage.description}</p>
                    ${guidesHtml}
                </div>
            `;
            
            timelineContainer.appendChild(stageEl);
        });
    }

    // Event Listeners
    let debounceTimer;
    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchStages, 300);
    });

    categoryFilter.addEventListener('change', fetchStages);

    // Assistant Toggle
    assistantBtn.addEventListener('click', () => {
        assistantPanel.classList.toggle('hidden');
        if (!assistantPanel.classList.contains('hidden')) {
            // Trigger animation
            assistantPanel.classList.add('animate-fade-in');
        }
    });

    closeAssistantBtn.addEventListener('click', () => {
        assistantPanel.classList.add('hidden');
    });

    // Handle FAQ clicks
    const faqButtons = document.querySelectorAll('.faq-btn');
    const chatMessages = document.getElementById('chat-messages');

    faqButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const question = e.target.textContent.trim();
            let answer = '';
            
            switch(question) {
                case 'What is the first step?':
                    answer = 'The first step is <strong>Voter Registration</strong>. You need to ensure your name is on the electoral roll. Check the timeline for dates!';
                    break;
                case 'Who can I contact?':
                    answer = 'Each stage has specific <strong>Guides or Officials</strong>. Click on their profiles in the timeline cards to reach out to them via LinkedIn.';
                    break;
                case 'What is the Break?':
                    answer = 'The <strong>Awareness Campaign Break</strong> is a 60-minute mandatory pause to educate voters before polling day.';
                    break;
            }

            // Append user question
            chatMessages.innerHTML += `
                <div class="flex justify-end mb-2">
                    <div class="bg-purple-600 text-white text-xs py-1 px-3 rounded-l-lg rounded-tr-lg inline-block max-w-[80%]">
                        ${question}
                    </div>
                </div>
            `;

            // Scroll to bottom
            chatMessages.scrollTop = chatMessages.scrollHeight;

            // Simulate typing delay
            setTimeout(() => {
                chatMessages.innerHTML += `
                    <div class="flex justify-start mb-2">
                        <div class="bg-slate-700 text-slate-200 text-xs py-2 px-3 rounded-r-lg rounded-tl-lg inline-block max-w-[90%]">
                            ${answer}
                        </div>
                    </div>
                `;
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 600);
        });
    });

    // Initial fetch
    fetchStages();
});
