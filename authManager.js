class AuthManager {
    static init() {
        this.setupAuthSelection();
        this.setupDifficultySelection();
        this.setupEventListeners();
    }

    static setupAuthSelection() {
        // Auth type selection
        document.querySelectorAll('.auth-option').forEach(option => {
            option.addEventListener('click', (e) => {
                const authType = e.currentTarget.dataset.type;
                this.showAuthSection(authType);
            });
        });

        // Back buttons
        document.querySelectorAll('.back-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                this.showAuthSelection();
            });
        });
    }

    static showAuthSelection() {
        document.getElementById('auth-selection').style.display = 'block';
        document.querySelectorAll('.auth-section').forEach(section => {
            section.style.display = 'none';
        });
    }

    static showAuthSection(authType) {
        document.getElementById('auth-selection').style.display = 'none';
        document.querySelectorAll('.auth-section').forEach(section => {
            section.style.display = 'none';
        });
        document.getElementById(`${authType}-section`).style.display = 'block';
    }

    static setupDifficultySelection() {
        const difficultyBtns = document.querySelectorAll('.difficulty-btn');
        const difficultyInputs = document.querySelectorAll('.difficulty-input');

        difficultyBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove selected class from all buttons in same group
                const parent = this.closest('.difficulty-section');
                parent.querySelectorAll('.difficulty-btn').forEach(b => {
                    b.classList.remove('selected');
                });
                
                // Add selected class to clicked button
                this.classList.add('selected');
                
                // Update all hidden inputs
                const difficulty = this.dataset.difficulty;
                difficultyInputs.forEach(input => {
                    input.value = difficulty;
                });
            });
        });
    }

    static async register() {
        const form = document.getElementById('register-form');
        const formData = new FormData(form);
        
        // Validation
        if (formData.get('password') !== formData.get('confirm_password')) {
            alert('Passwords do not match!');
            return;
        }

        try {
            const response = await fetch('auth/register.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                this.startGame(formData.get('username'), formData.get('difficulty'), 'registered');
            } else {
                alert('Error: ' + result.error);
            }
        } catch (error) {
            alert('Registration failed: ' + error.message);
        }
    }

    static async login() {
        const form = document.getElementById('login-form');
        const formData = new FormData(form);

        try {
            const response = await fetch('auth/login.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                this.startGame(formData.get('username'), formData.get('difficulty'), 'registered');
            } else {
                alert('Error: ' + result.error);
            }
        } catch (error) {
            alert('Login failed: ' + error.message);
        }
    }

    // Your existing startGame method remains the same
    static startGame(playerName, difficulty, userType = 'guest') {
        // Redirect to game with parameters
        window.location.href = `game.php?user=${encodeURIComponent(playerName)}&difficulty=${difficulty}&type=${userType}`;
    }
}