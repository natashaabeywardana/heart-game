class GameManager {
    static currentGame = {
        playerName: '',
        difficulty: 'medium',
        score: 0,
        timeLeft: 60,
        timer: null,
        currentHearts: 0,
        currentCarrots: 0
    };

    static difficulties = {
        easy: { time: 90, minHearts: 3, maxHearts: 8, minCarrots: 2, maxCarrots: 5 },
        medium: { time: 60, minHearts: 5, maxHearts: 12, minCarrots: 3, maxCarrots: 8 },
        hard: { time: 45, minHearts: 8, maxHearts: 20, minCarrots: 5, maxCarrots: 15 }
    };

    static init() {
        console.log('GameManager initialized');
        this.setupEventListeners();
    }

    static setupEventListeners() {
        // These will be set up when the game starts
        console.log('Event listeners ready');
    }

    static startNewGame(playerName, difficulty) {
        this.currentGame = {
            playerName,
            difficulty,
            score: 0,
            timeLeft: this.difficulties[difficulty].time,
            timer: null,
            currentHearts: 0,
            currentCarrots: 0
        };

        console.log(`Starting new game for ${playerName} on ${difficulty} difficulty`);
        this.updateDisplay();
        this.generatePuzzle();
        this.startTimer();
        this.setupGameEvents();
    }

    static generatePuzzle() {
        const diff = this.difficulties[this.currentGame.difficulty];
        
        // Generate random counts
        this.currentGame.currentHearts = Math.floor(Math.random() * (diff.maxHearts - diff.minHearts + 1)) + diff.minHearts;
        this.currentGame.currentCarrots = Math.floor(Math.random() * (diff.maxCarrots - diff.minCarrots + 1)) + diff.minCarrots;

        console.log(`Generated puzzle: ${this.currentGame.currentHearts} hearts, ${this.currentGame.currentCarrots} carrots`);

        // Display hearts and carrots in a mixed layout
        const puzzleImage = document.getElementById('puzzle-image');
        const totalItems = this.currentGame.currentHearts + this.currentGame.currentCarrots;
        const items = [];
        
        // Create array with hearts and carrots
        for (let i = 0; i < this.currentGame.currentHearts; i++) items.push('❤️');
        for (let i = 0; i < this.currentGame.currentCarrots; i++) items.push('🥕');
        
        // Shuffle the array
        for (let i = items.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [items[i], items[j]] = [items[j], items[i]];
        }

        // Display in a grid-like format
        puzzleImage.innerHTML = '';
        items.forEach((item, index) => {
            const span = document.createElement('span');
            span.textContent = item + ' ';
            span.style.margin = '5px';
            puzzleImage.appendChild(span);
        });

        document.getElementById('message').textContent = `Count the HEARTS only! Difficulty: ${this.currentGame.difficulty}`;
        document.getElementById('message').style.color = '#ff6b8b';
        document.getElementById('answer').value = '';
        document.getElementById('answer').focus();
    }

    static startTimer() {
        this.updateTimerBar();
        
        if (this.currentGame.timer) {
            clearInterval(this.currentGame.timer);
        }

        this.currentGame.timer = setInterval(() => {
            this.currentGame.timeLeft--;
            this.updateTimerBar();

            if (this.currentGame.timeLeft <= 0) {
                this.endGame();
            }
        }, 1000);
    }

    static updateTimerBar() {
        const totalTime = this.difficulties[this.currentGame.difficulty].time;
        const percentage = (this.currentGame.timeLeft / totalTime) * 100;
        document.getElementById('timer-bar').style.width = `${percentage}%`;

        // Change color based on time
        if (percentage < 25) {
            document.getElementById('timer-bar').style.background = 'linear-gradient(90deg, #ff4757, #ff3742)';
        } else if (percentage < 50) {
            document.getElementById('timer-bar').style.background = 'linear-gradient(90deg, #ffa502, #ff7f00)';
        } else {
            document.getElementById('timer-bar').style.background = 'linear-gradient(90deg, #4CAF50, #8BC34A)';
        }
    }

    static setupGameEvents() {
        document.getElementById('submit-btn').onclick = () => this.checkAnswer();
        document.getElementById('skip-btn').onclick = () => this.skipPuzzle();
        document.getElementById('end-btn').onclick = () => this.endGame();
        
        document.getElementById('answer').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.checkAnswer();
            }
        });
    }

    static checkAnswer() {
        const userAnswer = parseInt(document.getElementById('answer').value);
        
        if (isNaN(userAnswer)) {
            document.getElementById('message').textContent = 'Please enter a valid number!';
            document.getElementById('message').style.color = 'red';
            return;
        }

        if (userAnswer === this.currentGame.currentHearts) {
            // Correct answer
            this.currentGame.score += 10;
            document.getElementById('message').textContent = '✅ Correct! +10 points';
            document.getElementById('message').style.color = 'green';
        } else {
            // Wrong answer
            this.currentGame.score = Math.max(0, this.currentGame.score - 5);
            document.getElementById('message').textContent = 
                `❌ Wrong! It was ${this.currentGame.currentHearts}. -5 points`;
            document.getElementById('message').style.color = 'red';
        }

        this.updateDisplay();
        
        // Next puzzle after short delay
        setTimeout(() => {
            this.generatePuzzle();
        }, 1500);
    }

    static skipPuzzle() {
        this.currentGame.score = Math.max(0, this.currentGame.score - 2);
        document.getElementById('message').textContent = 'Skipped! -2 points';
        document.getElementById('message').style.color = 'orange';
        
        this.updateDisplay();
        
        setTimeout(() => {
            this.generatePuzzle();
        }, 1000);
    }

    static updateDisplay() {
        document.getElementById('message').textContent = 
            `Score: ${this.currentGame.score} | Time: ${this.currentGame.timeLeft}s | Difficulty: ${this.currentGame.difficulty}`;
    }

    static endGame() {
        clearInterval(this.currentGame.timer);
        
        // Save score to leaderboard
        if (typeof LeaderboardManager !== 'undefined') {
            LeaderboardManager.addScore(this.currentGame.playerName, this.currentGame.score, this.currentGame.difficulty);
        }
        
        // Show stats section
        document.getElementById('game-section').style.display = 'none';
        document.getElementById('stats-section').style.display = 'block';
        
        this.showGameSummary();
    }

    static showGameSummary() {
        document.getElementById('player-summary').textContent = 
            `Great job, ${this.currentGame.playerName}! You played on ${this.currentGame.difficulty} difficulty.`;
        
        document.getElementById('final-score').textContent = this.currentGame.score;
        
        // Determine badge
        let badge = '🎖️ Participant';
        if (this.currentGame.score >= 100) badge = '🏆 Heart Master';
        else if (this.currentGame.score >= 50) badge = '🥈 Heart Expert';
        else if (this.currentGame.score >= 20) badge = '🥉 Heart Enthusiast';
        
        document.getElementById('badge').textContent = badge;
        
        // Load leaderboard
        if (typeof LeaderboardManager !== 'undefined') {
            LeaderboardManager.displayLeaderboard();
        }
        
        // Setup restart buttons
        document.getElementById('restart-btn').onclick = () => {
            document.getElementById('stats-section').style.display = 'none';
            document.getElementById('game-section').style.display = 'block';
            this.startNewGame(this.currentGame.playerName, this.currentGame.difficulty);
        };
        
        document.getElementById('back-btn').onclick = () => {
            AuthManager.showLogin();
        };
    }
}

document.addEventListener("sessionStarted", (e) => {
    console.log("🎮 Event: sessionStarted", e.detail);
});
document.addEventListener("puzzleLoaded", (e) => {
    console.log("🎮 Event: puzzleLoaded", e.detail);
});
document.addEventListener("puzzleSolved", (e) => {
    console.log("🎮 Event: puzzleSolved", e.detail);
});
document.addEventListener("puzzleWrong", (e) => {
    console.log("🎮 Event: puzzleWrong", e.detail);
});
document.addEventListener("puzzleTimeout", (e) => {
    console.log("🎮 Event: puzzleTimeout", e.detail);
});
document.addEventListener("sessionEnded", (e) => {
    console.log("🎮 Event: sessionEnded", e.detail);
});
// Initialize when ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => GameManager.init());
} else {
    GameManager.init();
}
const API_URL = "https://marcconrad.com/uob/heart/api.php";