@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mt-4 mb-3">Unibot</h2>

    <div class="chatbot-wrapper">

        <!-- Clear Chat Button -->
        <button class="clear-button" onclick="clearChat()">Clear Chat</button>

        <!-- Chat messages -->
        <div id="chatbotMessages"></div>

        <!-- Chat input -->
        <div class="chatbot-input">
            <input type="text" id="userInput" placeholder="Ask a question..." class="form-control">
            <button onclick="sendMessage()" class="btn btn-primary">Send</button>
        </div>
    </div>
</div>

<script>
    // FAQ knowledge base
    const faqBot = [
        { keywords: ["join club"], answer: "All registered students at UniKL MIIT can propose or join a club." },
        { keywords: ["propose new club", "make new club", "how to propose club"], answer: "Click on the 'Propose New Club' button on the Club Page, fill out the form including club name, description, banner, and profile image, then submit." },
        { keywords: ["approval time", "how long", "club proposal"], answer: "Proposals are reviewed by the SDCL/admins. Approval typically takes 3–5 business days." },
        { keywords: ["multiple clubs", "join multiple"], answer: "Yes, students can join multiple clubs, but membership approval may vary based on club capacity and committee decisions." },
        { keywords: ["approve members", "who approves"], answer: "Club advisors approve or reject membership requests. Once approved, you become an official member." },
        { keywords: ["merit points", "claim points"], answer: "After participating in club activities, your advisor verifies your attendance. You can claim your merit points under the Academic Merit section." }
    ];

    // Predefined FAQ questions
    const predefinedFAQ = [
        "Can I join a club?",
        "How do I propose a new club?",
        "How long will it take for my club proposal?",
        "How do I claim my merit points?",
        "Can I join multiple clubs?"
    ];

    function normalizeWords(text) {
        return text.toLowerCase().replace(/[^a-z0-9\s]/g, '').split(/\s+/);
    }

    // Start message
    window.addEventListener('DOMContentLoaded', () => {
        const chat = document.getElementById('chatbotMessages');
        const startDiv = document.createElement('div');
        startDiv.className = 'message bot-message';
        startDiv.textContent = "Hi, I'm Unibot, your virtual UniKL Skill Assistant. How may I assist you?";
        chat.appendChild(startDiv);
        chat.scrollTop = chat.scrollHeight;
    });

    function sendMessage(predefinedQuestion = null) {
        const rawInput = predefinedQuestion ? predefinedQuestion : document.getElementById('userInput').value.trim();
        if (!rawInput) return;

        const inputWords = normalizeWords(rawInput);
        let answer = null;

        if (["hi", "hello", "hey"].includes(rawInput.toLowerCase())) {
            answer = "Hi! How may I assist you?";
        } else {
            for (let item of faqBot) {
                for (let kw of item.keywords) {
                    const kwWords = normalizeWords(kw);
                    if (kwWords.every(word => inputWords.includes(word))) {
                        answer = item.answer;
                        break;
                    }
                }
                if (answer) break;
            }
        }

        const chat = document.getElementById('chatbotMessages');

        // User message
        const userDiv = document.createElement('div');
        userDiv.className = 'message user-message';
        userDiv.textContent = rawInput;
        chat.appendChild(userDiv);

        // Bot message
        const botDiv = document.createElement('div');
        botDiv.className = 'message bot-message';

        if (!answer) {
            botDiv.textContent = "Sorry, I don't know the answer to that. You can try asking one of these FAQ questions:";

            // Add buttons for FAQ inside the bot message
            const faqDiv = document.createElement('div');
            faqDiv.className = 'bot-faq-buttons';
            predefinedFAQ.forEach(q => {
                const btn = document.createElement('button');
                btn.textContent = q;
                btn.onclick = () => sendMessage(q);
                faqDiv.appendChild(btn);
            });
            botDiv.appendChild(faqDiv);
        } else {
            botDiv.textContent = answer;
        }

        chat.appendChild(botDiv);
        chat.scrollTop = chat.scrollHeight;
        document.getElementById('userInput').value = '';
    }

    // Clear chat function
    function clearChat() {
        const chat = document.getElementById('chatbotMessages');
        chat.innerHTML = '';
        const startDiv = document.createElement('div');
        startDiv.className = 'message bot-message';
        startDiv.textContent = "Hi, I'm Unibot, your virtual UniKL Skill Assistant. How may I assist you?";
        chat.appendChild(startDiv);
        chat.scrollTop = chat.scrollHeight;
    }

    // Allow Enter key
    document.getElementById('userInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') sendMessage();
    });
</script>

@endsection

<style>
.chatbot-wrapper {
    max-width: 700px;
    margin: 2rem auto 4rem;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    height: 600px;
}

.clear-button {
    margin: 0.5rem 1.5rem;
    padding: 0.4rem 0.8rem;
    background-color: #dc3545;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    align-self: flex-start;
    font-size: 0.9rem;
}

.clear-button:hover {
    background-color: #a71d2a;
}

#chatbotMessages {
    flex: 1;
    padding: 1rem 1.5rem;
    overflow-y: auto;
    background: #f1f3f5;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    scroll-behavior: smooth;
}

.message {
    padding: 0.7rem 1rem;
    border-radius: 12px;
    max-width: 75%;
    word-wrap: break-word;
}

.user-message {
    background-color: #007bff;
    color: white;
    align-self: flex-end;
    border-bottom-right-radius: 0;
}

.bot-message {
    background-color: #e9ecef;
    color: #212529;
    align-self: flex-start;
    border-bottom-left-radius: 0;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.chatbot-input {
    display: flex;
    border-top: 1px solid #ddd;
    flex-shrink: 0;
}

.chatbot-input input {
    flex: 1;
    padding: 0.9rem 1rem;
    border: none;
    outline: none;
    font-size: 1rem;
}

.chatbot-input button {
    padding: 0 1.5rem;
    background-color: #007bff;
    border: none;
    color: white;
    font-weight: 600;
    cursor: pointer;
}

.chatbot-input button:hover {
    background-color: #0056b3;
}

.bot-faq-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.bot-faq-buttons button {
    padding: 0.3rem 0.7rem;
    background-color: #6c757d;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.85rem;
}

.bot-faq-buttons button:hover {
    background-color: #495057;
}
</style>
