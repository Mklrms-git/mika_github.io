// Chatbot functionality
document.addEventListener('DOMContentLoaded', function() {
    const chatbotToggle = document.getElementById('chatbotToggle');
    const chatbotWindow = document.getElementById('chatbotWindow');
    const chatbotClose = document.getElementById('chatbotClose');
    const chatbotMessages = document.getElementById('chatbotMessages');
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotSend = document.getElementById('chatbotSend');
    const chatbotBadge = document.querySelector('.chatbot-badge');

    // Personal information about Mikaela
    const personalInfo = {
        name: "Mikaela P. Ramos",
        role: "Web Developer Intern Student",
        education: "Bachelor of Science in Information Technology, Expected Graduation: 2026",
        skills: ["HTML5", "CSS3", "JavaScript", "PHP", "MySQL", "Bootstrap"],
        interests: ["web development", "technology", "learning new programming languages", "building innovative solutions"],
        goals: "Seeking an internship to enhance technical skills, work on meaningful projects, and contribute to innovative solutions",
        personality: "Passionate about creating innovative solutions, dedicated to continuous learning, and eager to contribute to real-world projects",
        hobbies: ["coding", "web development", "learning new technologies", "working on projects"],
        favoriteTech: "I love working with PHP and MySQL for backend development, and I enjoy creating beautiful interfaces with HTML, CSS, and JavaScript",
        motivation: "My journey in technology began with curiosity and has evolved into a commitment to building efficient, user-friendly applications"
    };

    // Knowledge base for answering questions
    const knowledgeBase = [
        {
            keywords: ['name', 'who are you', 'what is your name'],
            response: `My name is ${personalInfo.name}. I'm a ${personalInfo.role}. Nice to meet you! 😊`
        },
        {
            keywords: ['education', 'school', 'university', 'degree', 'studying', 'graduate'],
            response: `I'm currently pursuing a ${personalInfo.education}. I'm passionate about learning and applying my knowledge in real-world projects!`
        },
        {
            keywords: ['skills', 'what can you do', 'technologies', 'programming languages', 'expertise'],
            response: `I'm skilled in ${personalInfo.skills.join(', ')}. I'm always learning and improving my technical abilities! 💻`
        },
        {
            keywords: ['hobbies', 'interests', 'what do you like', 'favorite', 'enjoy'],
            response: `I'm passionate about ${personalInfo.interests.join(', ')}. I love exploring new technologies and building innovative solutions! 🚀`
        },
        {
            keywords: ['goals', 'career', 'future', 'aspirations', 'dreams', 'plans'],
            response: `My career goal is ${personalInfo.goals}. I'm actively seeking opportunities to grow and contribute to meaningful projects!`
        },
        {
            keywords: ['personality', 'who are you as a person', 'describe yourself', 'character'],
            response: `I'm ${personalInfo.personality}. I believe in continuous learning and staying updated with the latest industry trends! ✨`
        },
        {
            keywords: ['php', 'mysql', 'backend', 'database'],
            response: `${personalInfo.favoriteTech}. I find backend development fascinating and enjoy solving complex problems!`
        },
        {
            keywords: ['motivation', 'why', 'inspired', 'passion'],
            response: `${personalInfo.motivation}. I believe in continuous learning and staying updated with the latest industry trends! 🌟`
        },
        {
            keywords: ['project', 'capstone', 'portfolio', 'work'],
            response: `I've worked on several projects including a Patient Record Management System as my capstone project. You can check out my projects section to learn more! 📁`
        },
        {
            keywords: ['contact', 'email', 'reach', 'get in touch', 'connect'],
            response: `You can reach out to me through the contact form on this website, or connect with me on social media. I'd love to hear from you! 📧`
        },
        {
            keywords: ['hello', 'hi', 'hey', 'greetings'],
            response: `Hello! 👋 I'm here to answer questions about ${personalInfo.name}. What would you like to know?`
        },
        {
            keywords: ['thank', 'thanks'],
            response: `You're welcome! 😊 Feel free to ask me anything else about ${personalInfo.name}.`
        },
        {
            keywords: ['age', 'old', 'birthday', 'born'],
            response: `I prefer to keep some personal details private, but I'm a student pursuing my IT degree and expected to graduate in 2026! 🎓`
        },
        {
            keywords: ['location', 'where', 'live', 'from', 'city', 'country'],
            response: `I'm currently focusing on my studies and career development. Feel free to reach out through the contact form if you'd like to connect! 📍`
        },
        {
            keywords: ['experience', 'work experience', 'internship', 'job'],
            response: `I'm actively seeking internship opportunities to gain real-world experience and apply my knowledge. I'm eager to contribute to innovative projects! 💼`
        }
    ];

    // Default responses
    const defaultResponses = [
        "That's an interesting question! Could you tell me more about what you'd like to know?",
        "I'm not sure about that specific detail, but I'd be happy to answer other questions about Mikaela's background, skills, or projects!",
        "Hmm, I might not have that information. Feel free to ask about her education, skills, projects, or career goals!",
        "I'd love to help! Try asking about her skills, education, projects, or interests.",
        "That's a great question! You might find more details in the About section, or feel free to ask something else!"
    ];

    // Toggle chatbot window
    chatbotToggle.addEventListener('click', function() {
        chatbotWindow.classList.toggle('active');
        if (chatbotWindow.classList.contains('active')) {
            chatbotBadge.style.display = 'none';
            chatbotInput.focus();
        }
    });

    // Close chatbot window
    chatbotClose.addEventListener('click', function() {
        chatbotWindow.classList.remove('active');
    });

    // Send message function
    function sendMessage() {
        const userMessage = chatbotInput.value.trim();
        if (userMessage === '') return;

        // Add user message to chat
        addMessage(userMessage, 'user');
        chatbotInput.value = '';

        // Show typing indicator
        showTypingIndicator();

        // Simulate AI thinking time
        setTimeout(() => {
            removeTypingIndicator();
            const botResponse = getBotResponse(userMessage);
            addMessage(botResponse, 'bot');
        }, 1000 + Math.random() * 1000); // Random delay between 1-2 seconds
    }

    // Add message to chat
    function addMessage(message, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `chatbot-message ${sender}-message`;

        const avatarDiv = document.createElement('div');
        avatarDiv.className = 'message-avatar';
        avatarDiv.innerHTML = sender === 'bot' ? '<i class="fas fa-robot"></i>' : '<i class="fas fa-user"></i>';

        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';
        const pTag = document.createElement('p');
        pTag.textContent = message;
        contentDiv.appendChild(pTag);

        messageDiv.appendChild(avatarDiv);
        messageDiv.appendChild(contentDiv);

        chatbotMessages.appendChild(messageDiv);
        scrollToBottom();
    }

    // Show typing indicator
    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'chatbot-message bot-message';
        typingDiv.id = 'typingIndicator';

        const avatarDiv = document.createElement('div');
        avatarDiv.className = 'message-avatar';
        avatarDiv.innerHTML = '<i class="fas fa-robot"></i>';

        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';
        contentDiv.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';

        typingDiv.appendChild(avatarDiv);
        typingDiv.appendChild(contentDiv);
        chatbotMessages.appendChild(typingDiv);
        scrollToBottom();
    }

    // Remove typing indicator
    function removeTypingIndicator() {
        const typingIndicator = document.getElementById('typingIndicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
    }

    // Get bot response based on user input
    function getBotResponse(userInput) {
        const lowerInput = userInput.toLowerCase();

        // Check knowledge base for matching keywords
        for (const item of knowledgeBase) {
            for (const keyword of item.keywords) {
                if (lowerInput.includes(keyword)) {
                    return item.response;
                }
            }
        }

        // Check for specific patterns
        if (lowerInput.includes('how are you') || lowerInput.includes("how's it going")) {
            return "I'm doing great! Thanks for asking. I'm here to help you learn more about Mikaela. What would you like to know? 😊";
        }

        if (lowerInput.includes('help') || lowerInput.includes('what can you')) {
            return "I can answer questions about Mikaela's background, education, skills, projects, interests, and career goals. Just ask me anything! 💡";
        }

        // Return random default response
        return defaultResponses[Math.floor(Math.random() * defaultResponses.length)];
    }

    // Scroll to bottom of messages
    function scrollToBottom() {
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // Event listeners
    chatbotSend.addEventListener('click', sendMessage);
    chatbotInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

    // Hide badge after first interaction
    let hasInteracted = false;
    chatbotToggle.addEventListener('click', function() {
        if (!hasInteracted && chatbotWindow.classList.contains('active')) {
            hasInteracted = true;
        }
    });

    // Initialize - hide badge after 5 seconds
    setTimeout(() => {
        if (!hasInteracted) {
            chatbotBadge.style.display = 'none';
        }
    }, 5000);
});

