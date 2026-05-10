class LeaderboardManager {
    static STORAGE_KEY = 'heartGameLeaderboard';

    static init() {
        console.log('LeaderboardManager initialized');
    }

    static getLeaderboard() {
        const stored = localStorage.getItem(this.STORAGE_KEY);
        return stored ? JSON.parse(stored) : [];
    }

    static saveLeaderboard(leaderboard) {
        localStorage.setItem(this.STORAGE_KEY, JSON.stringify(leaderboard));
    }

    static addScore(playerName, score, difficulty) {
        const leaderboard = this.getLeaderboard();
        const timestamp = new Date().toISOString();
        
        leaderboard.push({
            playerName,
            score,
            difficulty,
            timestamp
        });
        
        // Sort by score descending and keep top 10
        leaderboard.sort((a, b) => b.score - a.score);
        const topScores = leaderboard.slice(0, 10);
        
        this.saveLeaderboard(topScores);
        return topScores;
    }

    static displayLeaderboard() {
        const leaderboard = this.getLeaderboard();
        const listElement = document.getElementById('leaderboard');
        
        if (!listElement) return;
        
        listElement.innerHTML = '';
        
        if (leaderboard.length === 0) {
            listElement.innerHTML = '<li>No scores yet. Be the first!</li>';
            return;
        }
        
        leaderboard.forEach((entry, index) => {
            const li = document.createElement('li');
            li.innerHTML = `
                <span>${index + 1}. ${entry.playerName} (${entry.difficulty})</span>
                <span>${entry.score} pts</span>
            `;
            listElement.appendChild(li);
        });
    }

    static clearLeaderboard() {
        localStorage.removeItem(this.STORAGE_KEY);
        this.displayLeaderboard();
    }
}

// Initialize when ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => LeaderboardManager.init());
} else {
    LeaderboardManager.init();
}