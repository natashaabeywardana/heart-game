<?php
session_start();

// Check if user is logged in - if not, redirect to index
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];
$difficulty = $_SESSION['difficulty'] ?? 'medium';
$game_mode = $_SESSION['game_mode'] ?? 'floating';
$avatar = $_SESSION['avatar'] ?? '👤'; // Default avatar
$version = time();

// Map game modes to display names
$game_mode_names = [
    'floating' => 'Floating Hearts',
    'memory' => 'Memory Match', 
    'speed' => 'Speed Count',
    'pattern' => 'Pattern Finder',
    'math' => 'Math Equations'
];

$game_mode_display = $game_mode_names[$game_mode] ?? 'Floating Hearts';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Heart Master - <?php echo $game_mode_display; ?> Mode</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        :root {
            --bg-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --bg-secondary: white;
            --bg-tertiary: #f8f9fa;
            --text-primary: #333;
            --text-secondary: #666;
            --text-inverse: white;
            --border-color: #e0e0e0;
            --card-bg: white;
            --input-bg: white;
            --shadow: rgba(0,0,0,0.1);
        }

        [data-theme="dark"] {
            --bg-primary: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            --bg-secondary: #1e1e2e;
            --bg-tertiary: #2a2a3e;
            --text-primary: #e0e0e0;
            --text-secondary: #b0b0b0;
            --text-inverse: #1e1e2e;
            --border-color: #3a3a4e;
            --card-bg: #252538;
            --input-bg: #2a2a3e;
            --shadow: rgba(0,0,0,0.5);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-primary);
            min-height: 100vh;
            padding: 20px;
            color: var(--text-primary);
            transition: background 0.3s ease, color 0.3s ease;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        .game-container {
            max-width: 1000px;
            margin: 0 auto;
            background: var(--bg-secondary);
            border-radius: 20px;
            box-shadow: 0 20px 40px var(--shadow);
            overflow: hidden;
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }
        
        .game-header {
            background: linear-gradient(135deg, #ff6b6b, #ff8e8e);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        
        .game-header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .user-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255,255,255,0.2);
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
        }

        .player-avatar {
            font-size: 2em;
            margin-right: 10px;
            cursor: pointer;
            transition: transform 0.3s ease;
            display: inline-block;
        }

        .player-avatar:hover {
            transform: scale(1.2) rotate(5deg);
        }

        .avatar-selector {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .avatar-selector.active {
            display: flex;
        }

        .avatar-modal {
            background: var(--bg-secondary);
            padding: 30px;
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 40px var(--shadow);
        }

        .avatar-modal h3 {
            color: var(--text-primary);
            margin-bottom: 20px;
            font-size: 1.5em;
        }

        .avatar-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 15px;
            margin: 20px 0;
        }

        @media (max-width: 768px) {
            .avatar-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 10px;
            }

            .avatar-modal {
                padding: 20px;
            }

            .avatar-option {
                font-size: 2em;
                padding: 12px;
            }

            .player-avatar {
                font-size: 1.5em;
            }
        }

        @media (max-width: 480px) {
            .avatar-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .avatar-option {
                font-size: 1.8em;
                padding: 10px;
            }
        }

        .avatar-option {
            font-size: 2.5em;
            padding: 15px;
            border: 3px solid var(--border-color);
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: var(--card-bg);
        }

        .avatar-option:hover {
            transform: scale(1.2);
            border-color: #ff6b6b;
            box-shadow: 0 5px 15px var(--shadow);
        }

        .avatar-option.selected {
            border-color: #4CAF50;
            background: linear-gradient(135deg, #e8f5e8, #d4edda);
            transform: scale(1.1);
        }

        .avatar-close {
            margin-top: 20px;
            padding: 10px 20px;
            background: #ff6b6b;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .leaderboard-avatar {
            font-size: 1.5em;
            margin-right: 10px;
            display: inline-block;
        }
        
        .game-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            padding: 20px;
            background: var(--bg-tertiary);
            transition: background 0.3s ease;
        }
        
        .stat-card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px var(--shadow);
            border-left: 5px solid #ff6b6b;
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }
        
        .stat-card h3 {
            color: var(--text-secondary);
            font-size: 0.9em;
            margin-bottom: 5px;
            transition: color 0.3s ease;
        }
        
        .stat-card .value {
            font-size: 1.8em;
            font-weight: bold;
            color: var(--text-primary);
            transition: color 0.3s ease;
        }
        
        .puzzle-area {
            padding: 30px;
            text-align: center;
        }
        
        .game-display-area {
            min-height: 450px;
            border: 3px solid #ff6b6b;
            border-radius: 20px;
            margin: 20px 0;
            position: relative;
            background: var(--bg-tertiary);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            overflow: hidden;
            transition: opacity 0.5s ease-in-out, transform 0.5s ease-in-out, background 0.3s ease;
            opacity: 1;
            transform: scale(1);
        }

        [data-theme="dark"] .game-display-area {
            background: linear-gradient(135deg, #2a1a2e, #1e1623);
        }

        .game-display-area.fade-out {
            opacity: 0;
            transform: scale(0.95);
        }

        .game-display-area.fade-in {
            opacity: 0;
            transform: scale(1.05);
            animation: fadeIn 0.5s ease-in-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(1.05);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .floating-item {
            position: absolute;
            font-size: 35px;
            animation: float 4s infinite ease-in-out;
            filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.2));
            z-index: 1;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
            25% { transform: translate(10px, -15px) rotate(5deg) scale(1.1); }
            50% { transform: translate(-8px, -25px) rotate(-3deg) scale(0.9); }
            75% { transform: translate(12px, -12px) rotate(2deg) scale(1.05); }
        }
        
        /* Memory Game Styles */
        .memory-stats {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 15px 0;
            flex-wrap: wrap;
        }

        .memory-stat {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            padding: 10px 18px;
            border-radius: 25px;
            box-shadow: 0 4px 15px rgba(255,107,107,0.2);
            border: 2px solid transparent;
            background-clip: padding-box;
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9em;
            transition: all 0.3s ease;
        }

        .memory-stat::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 25px;
            padding: 2px;
            background: linear-gradient(135deg, #ff6b6b, #ffa94d);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: subtract;
            -webkit-mask-composite: xor;
            z-index: -1;
        }

        .stat-label {
            color: var(--text-secondary);
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .stat-value {
            color: var(--text-primary);
            font-weight: bold;
            font-size: 1.1em;
            transition: color 0.3s ease;
        }

        .memory-matches-display {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .heart-match, .carrot-match {
            display: flex;
            align-items: center;
            gap: 4px;
            font-weight: bold;
            font-size: 1em;
        }

        .heart-match {
            color: #ff6b6b;
        }

        .carrot-match {
            color: #ffa94d;
        }

        .memory-grid {
            display: grid;
            gap: 8px;
            margin: 20px auto;
            width: 100%;
            max-width: 500px;
            perspective: 600px;
        }

        .memory-card {
            aspect-ratio: 1;
            background: transparent;
            border-radius: 16px;
            cursor: pointer;
            position: relative;
            transition: transform 0.2s ease-out, box-shadow 0.2s ease-out;
            min-height: 60px;
            box-shadow: 0 4px 12px rgba(255,107,107,0.15);
            transform: scale(1);
            overflow: hidden;
        }

        .memory-card:hover:not(.flipped):not(.matched) {
            transform: scale(1.05) translateY(-2px);
            box-shadow: 0 8px 20px rgba(255,107,107,0.25);
        }

        .memory-card:active:not(.flipped):not(.matched) {
            transform: scale(1.02) translateY(0px);
        }

        .memory-card.flipped {
            transform: scale(1);
        }

        .memory-card.matched {
            animation: cardMatchedPulse 0.8s ease-out;
        }

        .memory-card.hint-reveal {
            animation: hintGlow 1.5s ease-in-out;
        }

        .card-front {
            position: absolute;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 2.2em;
            border-radius: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: 3px solid #5a6fd8;
            transition: opacity 0.15s ease;
            overflow: hidden;
            z-index: 2;
        }

        .memory-card.flipped .card-front {
            opacity: 0;
            pointer-events: none;
        }

        .card-front::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-conic-gradient(
                from 0deg at 50% 50%,
                rgba(255,255,255,0.1) 0deg 10deg,
                transparent 10deg 20deg
            );
            animation: sparkle 3s linear infinite;
        }

        .card-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 20% 20%, rgba(255,255,255,0.15) 3px, transparent 3px),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.15) 3px, transparent 3px),
                radial-gradient(circle at 60% 40%, rgba(255,255,255,0.1) 2px, transparent 2px);
            background-size: 25px 25px, 30px 30px, 20px 20px;
            border-radius: 16px;
            opacity: 0.6;
        }

        .card-question {
            z-index: 2;
            color: white;
            text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
            font-weight: bold;
            filter: drop-shadow(0 0 8px rgba(255,255,255,0.5));
        }

        .card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 2.5em;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--card-bg), rgba(255,255,255,0.9));
            border: 3px solid var(--card-color, #4CAF50);
            transition: opacity 0.15s ease;
            box-shadow: inset 0 2px 10px rgba(0,0,0,0.1);
            position: relative;
            opacity: 0;
            pointer-events: none;
        }

        .memory-card.flipped .card-back {
            opacity: 1;
            pointer-events: auto;
        }

        .card-emoji {
            filter: drop-shadow(3px 3px 6px rgba(0,0,0,0.3));
            transition: transform 0.1s ease, filter 0.1s ease;
            z-index: 1;
            opacity: 1;
            visibility: visible;
        }

        .card-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80%;
            height: 80%;
            border-radius: 50%;
            background: radial-gradient(circle, var(--card-color, #4CAF50) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 0;
        }

        /* Special styling for different heart types */
        .memory-card[data-type="heart"] .card-back {
            background: linear-gradient(135deg, var(--card-bg), rgba(255,255,255,0.9), var(--card-color, #4CAF50));
        }

        /* Special styling for different heart types */
        .memory-card[data-type="heart"] .card-emoji {
            text-shadow: 0 0 8px var(--card-color, #ff6b6b);
        }

        /* Special styling for different carrot types */
        .memory-card[data-type="carrot"] .card-back {
            background: linear-gradient(135deg, var(--card-bg), rgba(255,255,255,0.9), var(--card-color, #4CAF50));
            border: 3px solid var(--card-color, #4CAF50);
        }

        /* Rainbow carrot special effects */
        .memory-card[data-variant="rainbow"] .card-back {
            background: linear-gradient(45deg, #ff0000, #ff8000, #ffff00, #00ff00, #0000ff, #8000ff);
            animation: rainbowGlow 2s ease-in-out infinite alternate;
        }

        /* Mystic carrot effects */
        .memory-card[data-variant="mystic"] .card-back {
            box-shadow: 0 0 20px var(--card-color, #8a2be2), inset 0 0 20px rgba(138, 43, 226, 0.3);
        }

        /* Golden carrot effects */
        .memory-card[data-variant="gold"] .card-back {
            box-shadow: 0 0 15px var(--card-color, #ffd700), inset 0 0 15px rgba(255, 215, 0, 0.3);
        }

        .memory-card.flipped .card-emoji {
            transform: scale(1.2) rotate(5deg);
            filter: drop-shadow(4px 4px 8px rgba(0,0,0,0.4));
        }

        .memory-card.flipped .card-glow {
            opacity: 0.3;
        }

        .memory-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        /* Memory Game Animations */
        @keyframes sparkle {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes cardMatchHeart {
            0% { transform: scale(1); }
            25% { transform: scale(1.3) rotate(10deg); }
            50% { transform: scale(1.1) rotate(-5deg); }
            75% { transform: scale(1.2) rotate(5deg); }
            100% { transform: scale(1) rotate(0deg); }
        }

        @keyframes cardMatchCarrot {
            0% { transform: scale(1); }
            25% { transform: scale(1.25) rotate(-8deg); }
            50% { transform: scale(1.15) rotate(8deg); }
            75% { transform: scale(1.1) rotate(-3deg); }
            100% { transform: scale(1) rotate(0deg); }
        }

        @keyframes cardShake {
            0%, 100% { transform: translateX(0) rotate(0deg); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-6px) rotate(-3deg); }
            20%, 40%, 60%, 80% { transform: translateX(6px) rotate(3deg); }
        }

        @keyframes cardMatchedPulse {
            0% {
                box-shadow: 0 0 0 0 var(--card-color, rgba(76, 175, 80, 0.7));
                transform: scale(1);
            }
            50% {
                box-shadow: 0 0 0 15px var(--card-color, rgba(76, 175, 80, 0));
                transform: scale(1.05);
            }
            100% {
                box-shadow: 0 0 0 0 var(--card-color, rgba(76, 175, 80, 0));
                transform: scale(1);
            }
        }

        @keyframes hintGlow {
            0%, 100% {
                box-shadow: 0 0 25px rgba(255, 193, 7, 0.6), 0 0 40px rgba(255, 193, 7, 0.3);
                transform: scale(1);
            }
            50% {
                box-shadow: 0 0 35px rgba(255, 193, 7, 0.9), 0 0 60px rgba(255, 193, 7, 0.5);
                transform: scale(1.12);
            }
        }

        @keyframes shuffleGrid {
            0%, 100% { transform: scale(1) rotate(0deg); }
            25% { transform: scale(1.08) rotate(3deg); }
            50% { transform: scale(0.92) rotate(-3deg); }
            75% { transform: scale(1.05) rotate(1.5deg); }
        }

        @keyframes bounceIn {
            0% { transform: scale(0.8); opacity: 0; }
            60% { transform: scale(1.05); opacity: 1; }
            80% { transform: scale(0.95); }
            100% { transform: scale(1); }
        }

        .memory-card.flipped .card-back {
            animation: bounceIn 0.2s ease-out;
        }

        /* Match Particles */
        .match-particle {
            position: fixed;
            font-size: 20px;
            pointer-events: none;
            z-index: 1000;
            animation: particleFly 1s ease-out forwards;
            filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.3));
        }

        @keyframes particleFly {
            0% {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
            50% {
                transform: scale(1.2) rotate(180deg) translate(var(--target-x), var(--target-y));
                opacity: 0.8;
            }
            100% {
                transform: scale(0.8) rotate(360deg) translate(var(--target-x), var(--target-y));
                opacity: 0;
            }
        }

        @keyframes rainbowGlow {
            0% {
                filter: brightness(1) saturate(1);
                box-shadow: 0 0 10px #ff0000;
            }
            16.66% {
                filter: brightness(1.1) saturate(1.2);
                box-shadow: 0 0 15px #ff8000;
            }
            33.33% {
                filter: brightness(1.2) saturate(1.3);
                box-shadow: 0 0 20px #ffff00;
            }
            50% {
                filter: brightness(1.1) saturate(1.2);
                box-shadow: 0 0 15px #00ff00;
            }
            66.66% {
                filter: brightness(1.2) saturate(1.3);
                box-shadow: 0 0 20px #0000ff;
            }
            83.33% {
                filter: brightness(1.1) saturate(1.2);
                box-shadow: 0 0 15px #8000ff;
            }
            100% {
                filter: brightness(1) saturate(1);
                box-shadow: 0 0 10px #ff0000;
            }
        }

        /* Speed Game Styles */
        .speed-container {
            position: relative;
            width: 100%;
            height: 350px;
            border: 2px dashed #ff6b6b;
            border-radius: 15px;
            margin: 20px 0;
            background: var(--bg-tertiary);
            transition: background 0.3s ease;
        }

        .speed-heart {
            position: absolute;
            font-size: 45px;
            animation: popIn 0.3s ease-out;
            z-index: 2;
        }

        @keyframes popIn {
            0% { transform: scale(0); }
            70% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        /* Pattern Game Styles */
        .pattern-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin: 20px auto;
            max-width: 350px;
            width: 100%;
        }

        .pattern-cell {
            aspect-ratio: 1;
            background: var(--bg-tertiary);
            border: 3px solid var(--border-color);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8em;
            cursor: pointer;
            transition: all 0.3s;
            min-height: 70px;
        }

        .pattern-cell:hover {
            transform: scale(1.05);
        }

        /* Math Equations Game Styles */
        .math-values-display {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin: 20px 0;
            padding: 20px;
            background: var(--bg-tertiary);
            border-radius: 15px;
            transition: background 0.3s ease;
        }

        .value-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5em;
            font-weight: bold;
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        .value-emoji {
            font-size: 2em;
            filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.2));
        }

        .value-equals {
            color: #666;
            margin: 0 5px;
        }

        .value-number {
            color: #4CAF50;
            font-size: 1.8em;
        }

        .math-equation-display {
            text-align: center;
            margin: 30px 0;
        }

        .equation-text {
            font-size: 1.4em;
            font-weight: bold;
            color: var(--text-primary);
            margin-bottom: 15px;
            transition: color 0.3s ease;
        }

        .equation-visual {
            font-size: 2.5em;
            margin: 20px 0;
            padding: 20px;
            background: var(--card-bg);
            border-radius: 15px;
            border: 2px solid #ff6b6b;
            display: inline-block;
            min-width: 300px;
            filter: drop-shadow(2px 2px 8px rgba(0,0,0,0.1));
            transition: background 0.3s ease, border-color 0.3s ease;
        }
        
        .input-section {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin: 25px 0;
        }
        
        #answer-input {
            padding: 15px 20px;
            font-size: 1.5em;
            width: 150px;
            text-align: center;
            border: 3px solid #4CAF50;
            border-radius: 15px;
            font-weight: bold;
            background: var(--input-bg);
            color: var(--text-primary);
            transition: all 0.3s;
        }
        
        #answer-input:focus {
            outline: none;
            border-color: #45a049;
            box-shadow: 0 0 10px rgba(76, 175, 80, 0.3);
        }
        
        .controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 20px 0;
        }
        
        .btn {
            padding: 15px 30px;
            font-size: 1.1em;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffa94d, #ff922b);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ff6b6b, #ff5252);
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .btn:active {
            transform: translateY(-1px);
        }
        
        .message {
            font-size: 1.3em;
            font-weight: bold;
            margin: 20px 0;
            padding: 20px;
            border-radius: 15px;
            min-height: 30px;
            transition: all 0.3s;
        }
        
        .message.correct {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border: 2px solid #c3e6cb;
        }
        
        .message.incorrect {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border: 2px solid #f5c6cb;
        }
        
        .stats-section {
            display: none;
            padding: 40px;
            text-align: center;
        }
        
        .stats-card {
            background: var(--card-bg);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px var(--shadow);
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }
        
        .final-score {
            font-size: 4em;
            font-weight: bold;
            color: #4CAF50;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .leaderboard {
            margin: 30px 0;
            text-align: left;
        }
        
        .leaderboard-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            margin: 10px 0;
            background: var(--bg-tertiary);
            border-radius: 12px;
            border-left: 5px solid #4CAF50;
            transition: all 0.3s;
        }
        
        .leaderboard-item.highlight {
            background: var(--bg-tertiary);
            border-left-color: #ff6b6b;
            transform: scale(1.02);
            box-shadow: 0 5px 15px var(--shadow);
        }

        [data-theme="dark"] .leaderboard-item.highlight {
            background: linear-gradient(135deg, #2a3e2a, #1e2e1e);
        }
        
        .leaderboard-rank {
            font-weight: bold;
            color: var(--text-secondary);
            min-width: 30px;
            transition: color 0.3s ease;
        }
        
        .leaderboard-user {
            flex: 1;
            margin: 0 15px;
            font-weight: bold;
            color: var(--text-primary);
            transition: color 0.3s ease;
        }
        
        .leaderboard-score {
            font-weight: bold;
            color: #4CAF50;
            font-size: 1.1em;
        }
        
        .level-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: bold;
            margin-left: 10px;
        }
        
        .level-beginner { background: #4CAF50; color: white; }
        .level-intermediate { background: #ffa94d; color: white; }
        .level-advanced { background: #ff6b6b; color: white; }
        .level-expert { background: #9c27b0; color: white; }
        .level-master { background: #2196F3; color: white; }
        
        .progress-container {
            margin: 20px 0;
        }
        
        .progress-bar {
            width: 100%;
            height: 12px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4CAF50, #45a049);
            transition: width 0.5s ease;
            border-radius: 10px;
        }
        
        .level-text {
            font-size: 1.2em;
            font-weight: bold;
            margin: 10px 0;
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        .api-info {
            background: #e8f5e8;
            padding: 10px 15px;
            border-radius: 10px;
            margin: 10px 0;
            color: #2d5016;
            font-size: 0.9em;
            transition: background 0.3s ease, color 0.3s ease;
        }

        [data-theme="dark"] .api-info {
            background: #1e3e1e;
            color: #8fcc8f;
        }

        .game-instructions {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 10px;
            margin: 10px 0;
            color: #1565c0;
            font-size: 1em;
            font-weight: bold;
            transition: background 0.3s ease, color 0.3s ease;
        }

        [data-theme="dark"] .game-instructions {
            background: #1e2e3e;
            color: #8fb3ff;
        }

        .mode-indicator {
            background: rgba(255,255,255,0.3);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            margin-left: 10px;
            border: 2px solid rgba(255,255,255,0.5);
        }

        .dark-mode-toggle,
        .sound-toggle {
            position: absolute;
            top: 20px;
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.3);
            color: white;
            padding: 10px 15px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1.2em;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .dark-mode-toggle {
            right: 20px;
        }

            .sound-toggle {
            right: 80px;
        }

        @media (max-width: 768px) {
            .sound-toggle {
                right: 60px;
            }
        }

        @media (max-width: 480px) {
            .sound-toggle {
                right: 50px;
                padding: 8px 12px;
                font-size: 1em;
            }
        }

        .dark-mode-toggle:hover,
        .sound-toggle:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.1);
        }

        [data-theme="dark"] .dark-mode-toggle,
        [data-theme="dark"] .sound-toggle {
            background: rgba(0,0,0,0.3);
            border-color: rgba(255,255,255,0.2);
        }

        .sound-toggle.muted {
            opacity: 0.5;
        }

        .game-title {
            font-size: 1.5em;
            color: #ff6b6b;
            margin-bottom: 10px;
        }

        .puzzle-area {
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        .puzzle-area h2 {
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        .progress-bar {
            background: var(--bg-tertiary);
            transition: background 0.3s ease;
        }

        .message {
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        .stats-section h2,
        .stats-section h3,
        .stats-section p {
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        .stats-card h2 {
            color: var(--text-primary);
        }

        .leaderboard h3 {
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .game-container {
                border-radius: 15px;
            }

            .game-header {
                padding: 20px 15px;
            }

            .game-header h1 {
                font-size: 1.8em;
                margin-bottom: 8px;
            }

            .game-header p {
                font-size: 0.9em;
            }

            .user-info {
                flex-direction: column;
                gap: 10px;
                padding: 12px;
                text-align: center;
            }

            .user-info span {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 8px;
                width: 100%;
            }

            .user-info a {
                padding: 8px 15px;
                border-radius: 8px;
                background: rgba(255,255,255,0.2);
            }

            .mode-indicator {
                margin-left: 0;
                font-size: 0.85em;
            }

            .dark-mode-toggle,
            .sound-toggle {
                top: 10px;
                padding: 8px 12px;
                font-size: 1em;
            }

            .dark-mode-toggle {
                right: 10px;
            }

            .sound-toggle {
                right: 60px;
            }

            .game-stats {
                grid-template-columns: 1fr;
                gap: 10px;
                padding: 15px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card h3 {
                font-size: 0.85em;
            }

            .stat-card .value {
                font-size: 1.5em;
            }

            .progress-container {
                margin: 15px 10px;
            }

            .level-text {
                font-size: 1em;
                text-align: center;
            }

            .puzzle-area {
                padding: 15px;
            }

            .puzzle-area h2 {
                font-size: 1.3em;
            }

            .game-display-area {
                min-height: 300px;
                padding: 15px;
                margin: 15px 0;
            }

            .api-info,
            .game-instructions {
                font-size: 0.85em;
                padding: 12px;
            }

            .input-section {
                flex-direction: column;
                gap: 12px;
                margin: 20px 0;
            }

            #answer-input {
                width: 100%;
                max-width: 200px;
                font-size: 1.3em;
                padding: 12px 15px;
            }

            .controls {
                flex-direction: column;
                gap: 10px;
                margin: 15px 0;
            }

            .btn {
                width: 100%;
                max-width: 300px;
                padding: 12px 20px;
                font-size: 1em;
                justify-content: center;
            }

            .message {
                font-size: 1.1em;
                padding: 15px;
                margin: 15px 0;
            }

            /* Memory Game Mobile */
            .memory-stats {
                gap: 8px;
                margin: 12px 0;
                padding: 0 5px;
            }

            .memory-stat {
                padding: 8px 14px;
                font-size: 0.75em;
                border-radius: 20px;
            }

            .memory-matches-display {
                gap: 8px;
            }

            .heart-match, .carrot-match {
                font-size: 0.9em;
            }

            .memory-grid {
                gap: 5px;
                max-width: 100%;
                margin: 15px auto;
                padding: 0 5px;
            }

            .memory-card {
                min-height: 50px;
                border-radius: 12px;
            }

            .card-front,
            .card-back {
                font-size: 1.8em;
                border-radius: 12px;
            }

            .card-emoji {
                font-size: 2em;
            }

            .memory-controls {
                gap: 8px;
                margin: 15px 0;
                padding: 0 5px;
            }

            .memory-controls .btn {
                font-size: 0.85em;
                padding: 10px 12px;
                border-radius: 20px;
            }

            /* Pattern Game Mobile */
            .pattern-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
                max-width: 100%;
            }

            .pattern-cell {
                min-height: 60px;
                font-size: 1.5em;
            }

            /* Math Equations Mobile */
            .math-values-display {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }

            .value-item {
                font-size: 1.3em;
            }

            .value-emoji {
                font-size: 1.8em;
            }

            .equation-text {
                font-size: 1.2em;
            }

            .equation-visual {
                font-size: 2em;
                min-width: 250px;
                padding: 15px;
            }

            /* Speed Game Mobile */
            .speed-container {
                height: 250px;
            }

            .speed-heart {
                font-size: 35px;
            }

            /* Stats Section Mobile */
            .stats-section {
                padding: 20px 15px;
            }

            .stats-card {
                padding: 25px 20px;
            }

            .stats-card h2 {
                font-size: 1.5em;
            }

            .final-score {
                font-size: 3em;
            }

            .leaderboard {
                margin: 20px 0;
            }

            .leaderboard-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
                padding: 12px 15px;
            }

            .leaderboard-user,
            .leaderboard-score {
                margin: 0;
            }

            .floating-item {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 5px;
            }

            .game-header {
                padding: 15px 10px;
            }

            .game-header h1 {
                font-size: 1.5em;
            }

            .game-header p {
                font-size: 0.8em;
            }

            .game-stats {
                padding: 10px;
            }

            .stat-card {
                padding: 12px;
            }

            .stat-card .value {
                font-size: 1.3em;
            }

            .puzzle-area {
                padding: 10px;
            }

            .game-display-area {
                min-height: 250px;
                padding: 10px;
            }

            .memory-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .pattern-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            /* Memory Game Small Mobile */
            .memory-stats {
                flex-direction: column;
                align-items: center;
                gap: 6px;
                margin: 8px 0;
            }

            .memory-stat {
                padding: 6px 10px;
                font-size: 0.7em;
                border-radius: 18px;
            }

            .memory-matches-display {
                flex-direction: column;
                gap: 4px;
            }

            .heart-match, .carrot-match {
                font-size: 0.8em;
            }

            .memory-grid {
                gap: 3px;
                margin: 10px auto;
            }

            .memory-card {
                min-height: 42px;
                border-radius: 10px;
            }

            .card-front,
            .card-back {
                font-size: 1.5em;
                border-radius: 10px;
            }

            .card-emoji {
                font-size: 1.7em;
            }

            .memory-controls {
                flex-direction: column;
                gap: 6px;
                margin: 12px 0;
            }

            .memory-controls .btn {
                font-size: 0.8em;
                padding: 8px 10px;
                border-radius: 18px;
            }

            /* Math Equations Small Mobile */
            .math-values-display {
                padding: 10px;
            }

            .value-item {
                font-size: 1.1em;
            }

            .value-emoji {
                font-size: 1.5em;
            }

            .equation-text {
                font-size: 1em;
            }

            .equation-visual {
                font-size: 1.8em;
                min-width: 200px;
                padding: 12px;
            }

            #answer-input {
                font-size: 1.2em;
                padding: 10px 12px;
            }

            .btn {
                font-size: 0.95em;
                padding: 10px 15px;
            }

            .message {
                font-size: 1em;
                padding: 12px;
            }

            .level-text {
                font-size: 0.9em;
            }

            .stats-card h2 {
                font-size: 1.3em;
            }

            .final-score {
                font-size: 2.5em;
            }
        }

        /* Touch-friendly improvements */
        @media (hover: none) and (pointer: coarse) {
            .btn {
                min-height: 44px;
            }

            .memory-card,
            .pattern-cell {
                min-height: 70px;
            }

            .dark-mode-toggle,
            .sound-toggle {
                min-width: 44px;
                min-height: 44px;
            }

            #answer-input {
                min-height: 44px;
            }

            /* Remove hover effects on touch devices */
            .pattern-cell:hover {
                transform: none;
            }

            .btn:hover {
                transform: none;
            }
        }

        /* Landscape mobile adjustments */
        @media (max-width: 768px) and (orientation: landscape) {
            .game-display-area {
                min-height: 200px;
            }

            .game-header {
                padding: 15px;
            }

            .game-header h1 {
                font-size: 1.5em;
            }

            .puzzle-area {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="game-container">
        <!-- Game Section -->
        <div id="game-section">
            <div class="game-header">
                <button class="sound-toggle" id="sound-toggle" title="Toggle Sound Effects">
                    <i class="fas fa-volume-up" id="sound-icon"></i>
                </button>
                <button class="dark-mode-toggle" id="dark-mode-toggle" title="Toggle Dark Mode">
                    <i class="fas fa-moon" id="dark-mode-icon"></i>
                </button>
                <h1>💖 HEART MASTER 💖</h1>
                <p><?php echo $game_mode_display; ?> Mode Challenge</p>
                <div class="user-info">
                    <span>
                        <span class="player-avatar" id="player-avatar" title="Click to change avatar"><?php echo htmlspecialchars($avatar); ?></span>
                        <?php echo htmlspecialchars($username); ?>
                        <span class="mode-indicator">
                            <i class="fas fa-gamepad"></i> <?php echo $game_mode_display; ?>
                        </span>
                    </span>
                    <a href="logout.php" style="color: white; text-decoration: none;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
            
            <div class="game-stats">
                <div class="stat-card">
                    <h3>LEVEL</h3>
                    <div class="value"><span id="puzzle-number">1</span>/20</div>
                </div>
                <div class="stat-card">
                    <h3>SCORE</h3>
                    <div class="value" id="current-score">0</div>
                </div>
                <div class="stat-card">
                    <h3>TIME LEFT</h3>
                    <div class="value" id="time-left">30s</div>
                </div>
            </div>
            
            <div class="progress-container">
                <div class="level-text" id="level-text">
                    Level 1: Beginner | Mode: <?php echo $game_mode_display; ?> | Difficulty: <?php echo htmlspecialchars($difficulty); ?>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" id="progress-fill" style="width: 5%;"></div>
                </div>
            </div>
            
            <div class="puzzle-area">
                <h2 id="puzzle-instruction">Get Ready to Play!</h2>
                
                <div class="api-info" id="api-info">
                    <i class="fas fa-cloud-download-alt"></i> Using Heart Game API for puzzle data
                </div>
                
                <div class="game-instructions" id="game-instructions">
                    Loading your <?php echo $game_mode_display; ?> game...
                </div>
                
                <div class="game-display-area" id="game-display-area">
                    <!-- Game content will be loaded here -->
                    <div style="text-align: center; padding: 50px; color: #666;">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p style="margin-top: 20px; font-size: 1.2em;">Loading your <?php echo $game_mode_display; ?> game...</p>
                    </div>
                </div>
                
                <div class="message" id="message">Preparing your challenge...</div>
                
                <div class="input-section">
                    <input type="number" id="answer-input" placeholder="Enter number" min="0">
                    <button class="btn btn-primary" id="submit-btn">
                        <i class="fas fa-paper-plane"></i> Submit Answer
                    </button>
                </div>
                
                <div class="controls">
                    <button class="btn btn-warning" id="skip-btn">
                        <i class="fas fa-forward"></i> Skip Level (-10 pts)
                    </button>
                    <button class="btn btn-danger" id="end-btn">
                        <i class="fas fa-stop"></i> End Game
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Stats Section -->
        <div class="stats-section" id="stats-section">
            <div class="stats-card">
                <h2>🎉 CONGRATULATIONS! 🎉</h2>
                <p id="player-summary">You've completed the Heart Master challenge!</p>
                
                <div class="final-score" id="final-score">0</div>
                <p>Total Points Earned</p>
                
                <div class="leaderboard">
                    <h3><i class="fas fa-trophy"></i> LEADERBOARD</h3>
                    <div id="leaderboard">
                        <!-- Leaderboard will be loaded here -->
                    </div>
                </div>
                
                <div class="controls">
                    <button class="btn btn-primary" id="restart-btn">
                        <i class="fas fa-redo"></i> Play Again
                    </button>
                    <a href="change_mode.php" class="btn btn-warning">
                        <i class="fas fa-gamepad"></i> Change Game Mode
                    </a>
                    <a href="logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Avatar Selector Modal -->
    <div class="avatar-selector" id="avatar-selector">
        <div class="avatar-modal">
            <h3>🎭 Choose Your Avatar</h3>
            <div class="avatar-grid" id="avatar-grid">
                <!-- Avatars will be populated by JavaScript -->
            </div>
            <button class="avatar-close" id="avatar-close">Close</button>
        </div>
    </div>

    <script>
        console.log('🎮 HEART MASTER - <?php echo $game_mode_display; ?> MODE');
        const API_URL = "https://marcconrad.com/uob/heart/api.php";
        
        class HeartMasterGame {
            constructor() {
                this.currentPuzzle = 1;
                this.totalPuzzles = 20;
                this.score = 0;
                this.timeLeft = 30;
                this.timer = null;
                this.correctHearts = 0;
                this.currentItems = [];
                this.currentGameMode = '<?php echo $game_mode; ?>';
                this.memoryGameLocked = false;
                this.flippedCards = [];
                this.correctSelections = 0;
                
                this.difficulty = '<?php echo $difficulty; ?>';
                
                console.log('Starting <?php echo $game_mode; ?> mode with difficulty:', this.difficulty);
                this.levelConfig = this.getLevelConfig();
                this.init();
            }

            getLevelConfig() {
                const baseConfig = {
                    1: { minHearts: 4, maxHearts: 6, totalItems: 12, time: 30 },
                    2: { minHearts: 5, maxHearts: 7, totalItems: 14, time: 30 },
                    3: { minHearts: 6, maxHearts: 8, totalItems: 16, time: 30 },
                    4: { minHearts: 7, maxHearts: 9, totalItems: 18, time: 28 },
                    5: { minHearts: 8, maxHearts: 10, totalItems: 20, time: 28 },
                    6: { minHearts: 9, maxHearts: 11, totalItems: 22, time: 28 },
                    7: { minHearts: 10, maxHearts: 12, totalItems: 24, time: 25 },
                    8: { minHearts: 11, maxHearts: 13, totalItems: 26, time: 25 },
                    9: { minHearts: 12, maxHearts: 14, totalItems: 28, time: 25 },
                    10: { minHearts: 13, maxHearts: 15, totalItems: 30, time: 25 },
                    11: { minHearts: 14, maxHearts: 16, totalItems: 32, time: 22 },
                    12: { minHearts: 15, maxHearts: 17, totalItems: 34, time: 22 },
                    13: { minHearts: 16, maxHearts: 18, totalItems: 36, time: 22 },
                    14: { minHearts: 17, maxHearts: 19, totalItems: 38, time: 20 },
                    15: { minHearts: 18, maxHearts: 20, totalItems: 40, time: 20 },
                    16: { minHearts: 19, maxHearts: 21, totalItems: 42, time: 18 },
                    17: { minHearts: 20, maxHearts: 22, totalItems: 44, time: 18 },
                    18: { minHearts: 21, maxHearts: 23, totalItems: 46, time: 15 },
                    19: { minHearts: 22, maxHearts: 24, totalItems: 48, time: 15 },
                    20: { minHearts: 23, maxHearts: 25, totalItems: 50, time: 15 }
                };

                const difficultyMultipliers = {
                    easy: { timeMultiplier: 1.5, itemMultiplier: 0.8 },
                    medium: { timeMultiplier: 1.0, itemMultiplier: 1.0 },
                    hard: { timeMultiplier: 0.7, itemMultiplier: 1.2 },
                    expert: { timeMultiplier: 0.5, itemMultiplier: 1.4 }
                };

                const multiplier = difficultyMultipliers[this.difficulty] || difficultyMultipliers.medium;
                const config = {};

                for (let level = 1; level <= 20; level++) {
                    const base = baseConfig[level];
                    config[level] = {
                        minHearts: Math.max(3, Math.floor(base.minHearts * multiplier.itemMultiplier)),
                        maxHearts: Math.max(4, Math.floor(base.maxHearts * multiplier.itemMultiplier)),
                        totalItems: Math.max(8, Math.floor(base.totalItems * multiplier.itemMultiplier)),
                        time: Math.max(10, Math.floor(base.time * multiplier.timeMultiplier))
                    };
                }
                return config;
            }

            init() {
                console.log('🚀 Starting Heart Master - <?php echo $game_mode_display; ?> Mode');
                this.loadPuzzle(true); // true indicates initial load
                this.setupEventListeners();
            }

            async loadPuzzle(isInitialLoad = false) {
                this.resetTimer();
                const container = document.getElementById('game-display-area');
                
                // Remove fade-out class and prepare for fade-in (skip on initial load)
                container.classList.remove('fade-out');
                if (!isInitialLoad) {
                    container.classList.add('fade-in');
                }
                
                // Show loading state
                container.innerHTML = `
                    <div style="text-align: center; padding: 50px; color: #666;">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p style="margin-top: 20px; font-size: 1.2em;">Loading <?php echo $game_mode_display; ?> puzzle...</p>
                    </div>
                `;
                document.getElementById('message').textContent = 'Loading game...';

                // Reset game state
                this.memoryGameLocked = false;
                this.flippedCards = [];
                this.correctSelections = 0;

                try {
                    console.log("🔄 Fetching from Heart Game API...");
                    const response = await fetch(API_URL, { cache: "no-cache" });
                    
                    if (!response.ok) throw new Error(`API HTTP ${response.status}`);
                    
                    const data = await response.json();
                    console.log("✅ API Response received:", data);
                    
                    this.correctHearts = data.solution;
                    
                    document.getElementById('api-info').innerHTML = 
                        `<i class="fas fa-cloud-download-alt"></i> Heart Game API + <?php echo $game_mode_display; ?> Mode`;
                    
                    // Load the selected game mode
                    switch(this.currentGameMode) {
                        case 'floating':
                            this.loadFloatingHeartsMode();
                            break;
                        case 'memory':
                            this.loadMemoryMatchMode();
                            break;
                        case 'speed':
                            this.loadSpeedCountMode();
                            break;
                        case 'pattern':
                            this.loadPatternFinderMode();
                            break;
                        case 'math':
                            this.loadMathEquationsMode();
                            break;
                    }
                    
                } catch (error) {
                    console.error("❌ API Failed:", error);
                    this.loadFallbackMode();
                }
                
                this.updateDisplay();
                this.startTimer();
                this.updateLevelInfo();
                document.getElementById('answer-input').value = '';
                document.getElementById('answer-input').focus();
                
                // Ensure fade-in animation completes (only if fade-in was added)
                if (!isInitialLoad) {
                    setTimeout(() => {
                        container.classList.remove('fade-in');
                    }, 500);
                }
            }

            // 1. FLOATING HEARTS MODE
            loadFloatingHeartsMode() {
                const config = this.levelConfig[this.currentPuzzle];
                const totalItems = config.totalItems;
                
                this.currentItems = [];
                for (let i = 0; i < this.correctHearts; i++) {
                    this.currentItems.push('heart');
                }
                for (let i = this.correctHearts; i < totalItems; i++) {
                    this.currentItems.push('carrot');
                }
                
                this.shuffleArray(this.currentItems);
                
                const container = document.getElementById('game-display-area');
                container.innerHTML = '<div class="game-title">💖 Floating Hearts Mode</div>';
                
                const floatingContainer = document.createElement('div');
                floatingContainer.style.cssText = `
                    position: relative;
                    width: 100%;
                    height: 350px;
                    margin: 20px 0;
                `;
                container.appendChild(floatingContainer);
                
                this.currentItems.forEach((type, index) => {
                    const item = document.createElement('div');
                    item.className = 'floating-item';
                    item.innerHTML = type === 'heart' ? '❤️' : '🥕';
                    item.style.color = type === 'heart' ? '#ff6b6b' : '#ffa94d';
                    
                    const left = Math.random() * 85 + 5;
                    const top = Math.random() * 80 + 5;
                    
                    item.style.left = left + '%';
                    item.style.top = top + '%';
                    item.style.animationDelay = (Math.random() * 3) + 's';
                    item.style.animationDuration = (3 + Math.random() * 2) + 's';
                    
                    floatingContainer.appendChild(item);
                });
                
                document.getElementById('game-instructions').innerHTML = 
                    'Count all the hearts among the floating carrots!';
                document.getElementById('message').textContent = 
                    `Level ${this.currentPuzzle}: Count the floating hearts!`;
                document.getElementById('puzzle-instruction').textContent = 'Count the floating hearts! ❤️';
                
                // Show input for this mode
                document.getElementById('answer-input').style.display = 'block';
                document.getElementById('submit-btn').style.display = 'block';
            }

            // 2. MEMORY MATCH MODE
            loadMemoryMatchMode() {
                // Initialize memory game stats
                this.memoryMoves = 0;
                this.memoryHeartMatches = 0;
                this.memoryCarrotMatches = 0;
                this.memoryStartTime = Date.now();
                this.memoryHints = 3; // Available hints per level

                const config = this.levelConfig[this.currentPuzzle];
                const gridSize = this.getMemoryGridSize(this.currentPuzzle);

                const container = document.getElementById('game-display-area');
                container.innerHTML = `
                    <div class="game-title">🧠 Memory Match Challenge</div>
                    <div class="memory-stats">
                        <div class="memory-stat">
                            <span class="stat-label">Moves:</span>
                            <span class="stat-value" id="memory-moves">0</span>
                        </div>
                        <div class="memory-stat">
                            <span class="memory-matches-display">
                                <span class="heart-match">❤️ <span id="memory-hearts">0</span></span>
                                <span class="carrot-match">🥕 <span id="memory-carrots">0</span></span>
                            </span>
                        </div>
                        <div class="memory-stat">
                            <span class="stat-label">Hints:</span>
                            <span class="stat-value" id="memory-hints">${this.memoryHints}</span>
                        </div>
                        <div class="memory-stat">
                            <span class="stat-label">Time:</span>
                            <span class="stat-value" id="memory-time">00:00</span>
                        </div>
                    </div>
                    <div id="memory-grid" class="memory-grid" data-size="${gridSize}"></div>
                    <div class="memory-controls">
                        <button id="hint-btn" class="btn btn-warning">
                            <i class="fas fa-lightbulb"></i> Show Pair (-5 pts)
                        </button>
                        <button id="shuffle-btn" class="btn btn-primary">
                            <i class="fas fa-random"></i> Shuffle
                        </button>
                    </div>
                `;

                this.generateMemoryCards(gridSize);
                this.startMemoryTimer();

                document.getElementById('game-instructions').innerHTML =
                    `Match UNIQUE pairs! 💖 Red hearts with red hearts, 💕 Pink with pink, 🌈 Rainbow carrots with rainbow carrots! Each pair is different!`;
                document.getElementById('message').textContent =
                    `Level ${this.currentPuzzle}: Advanced Memory - Match unique colored pairs!`;
                document.getElementById('puzzle-instruction').textContent = 'Match unique colors! 🧠';

                // Setup control buttons
                document.getElementById('hint-btn').addEventListener('click', () => this.useMemoryHint());
                document.getElementById('shuffle-btn').addEventListener('click', () => this.shuffleMemoryCards());

                // Hide input for this mode
                document.getElementById('answer-input').style.display = 'none';
                document.getElementById('submit-btn').style.display = 'none';
            }

            getMemoryGridSize(level) {
                // Progressive grid sizes based on level
                if (level <= 3) return 4; // 4x4
                if (level <= 6) return 5; // 5x5
                if (level <= 10) return 6; // 6x6
                if (level <= 15) return 7; // 7x7
                return 8; // 8x8 for expert levels
            }

            generateMemoryCards(gridSize) {
                const totalCards = gridSize * gridSize;
                const cards = [];
                
                // Define different heart types with unique colors
                const heartTypes = [
                    { emoji: '❤️', color: '#ff6b6b', name: 'red' },
                    { emoji: '💖', color: '#ff69b4', name: 'pink' },
                    { emoji: '💕', color: '#ff1493', name: 'hotpink' },
                    { emoji: '💗', color: '#ffb6c1', name: 'lightpink' },
                    { emoji: '💓', color: '#dc143c', name: 'crimson' },
                    { emoji: '💘', color: '#ff6347', name: 'coral' },
                    { emoji: '💝', color: '#ff69b4', name: 'deeppink' },
                    { emoji: '💟', color: '#ff4500', name: 'orangered' }
                ];

                // Define different carrot types with unique visual styles
                const carrotTypes = [
                    { emoji: '🥕', color: '#ffa94d', name: 'orange', style: 'filter: hue-rotate(0deg)' },
                    { emoji: '🥕', color: '#ffd700', name: 'gold', style: 'filter: brightness(1.2) contrast(1.1)' }, // Golden carrot
                    { emoji: '🥕', color: '#9370db', name: 'purple', style: 'filter: hue-rotate(270deg)' }, // Purple carrot
                    { emoji: '🌈', color: '#ff6347', name: 'rainbow', style: 'background: linear-gradient(45deg, #ff0000, #ff8000, #ffff00, #00ff00, #0000ff, #8000ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;' }, // Rainbow carrot
                    { emoji: '🥕', color: '#32cd32', name: 'lime', style: 'filter: hue-rotate(90deg) brightness(1.1)' }, // Green carrot
                    { emoji: '🥕', color: '#ff4500', name: 'redorange', style: 'filter: hue-rotate(15deg) saturate(1.3)' }, // Red carrot
                    { emoji: '🥕', color: '#daa520', name: 'goldenrod', style: 'filter: sepia(0.3) brightness(1.1)' }, // Bronze carrot
                    { emoji: '✨', color: '#8a2be2', name: 'mystic', style: 'filter: drop-shadow(0 0 8px #8a2be2) brightness(1.3)' } // Mystic carrot
                ];

                // Calculate how many pairs of each type we need
                const totalPairs = Math.floor(totalCards / 2);
                const heartPairs = Math.min(Math.ceil(totalPairs / 2), heartTypes.length);
                const carrotPairs = Math.min(totalPairs - heartPairs, carrotTypes.length);

                // Create unique heart pairs
                for (let i = 0; i < heartPairs; i++) {
                    const heartType = heartTypes[i];
                    cards.push({
                        emoji: heartType.emoji,
                        type: 'heart',
                        id: i,
                        color: heartType.color,
                        variant: heartType.name
                    });
                    cards.push({
                        emoji: heartType.emoji,
                        type: 'heart',
                        id: i,
                        color: heartType.color,
                        variant: heartType.name
                    });
                }

                // Create unique carrot pairs
                for (let i = 0; i < carrotPairs; i++) {
                    const carrotType = carrotTypes[i];
                    cards.push({
                        emoji: carrotType.emoji,
                        type: 'carrot',
                        id: i,
                        color: carrotType.color,
                        variant: carrotType.name,
                        style: carrotType.style
                    });
                    cards.push({
                        emoji: carrotType.emoji,
                        type: 'carrot',
                        id: i,
                        color: carrotType.color,
                        variant: carrotType.name,
                        style: carrotType.style
                    });
                }

                // If we still need more cards, add more pairs from the beginning
                while (cards.length < totalCards) {
                    const remainingPairs = Math.floor((totalCards - cards.length) / 2);
                    for (let i = 0; i < remainingPairs && cards.length < totalCards; i++) {
                        const heartType = heartTypes[i % heartTypes.length];
                        cards.push({
                            emoji: heartType.emoji,
                            type: 'heart',
                            id: heartPairs + i,
                            color: heartType.color,
                            variant: heartType.name
                        });
                        cards.push({
                            emoji: heartType.emoji,
                            type: 'heart',
                            id: heartPairs + i,
                            color: heartType.color,
                            variant: heartType.name
                        });
                    }
                }

                // Trim to exact size
                cards.splice(totalCards);
                
                this.shuffleArray(cards);
                
                const memoryGrid = document.getElementById('memory-grid');
                memoryGrid.innerHTML = '';
                memoryGrid.style.gridTemplateColumns = `repeat(${gridSize}, 1fr)`;
                
                cards.forEach((cardData, index) => {
                    const card = document.createElement('div');
                    card.className = 'memory-card';
                    card.dataset.type = cardData.type;
                    card.dataset.id = cardData.id;
                    card.dataset.variant = cardData.variant;
                    card.style.setProperty('--card-color', cardData.color);
                    card.innerHTML = `
                        <div class="card-front">
                            <div class="card-pattern"></div>
                            <div class="card-question">?</div>
                        </div>
                        <div class="card-back">
                            <div class="card-emoji" style="${cardData.style || ''}">${cardData.emoji}</div>
                            <div class="card-glow"></div>
                        </div>
                    `;
                    card.addEventListener('click', () => this.flipMemoryCard(card, cardData));
                    memoryGrid.appendChild(card);
                });
            }

            startMemoryTimer() {
                this.memoryTimer = setInterval(() => {
                    const elapsed = Math.floor((Date.now() - this.memoryStartTime) / 1000);
                    const minutes = Math.floor(elapsed / 60);
                    const seconds = elapsed % 60;
                    document.getElementById('memory-time').textContent =
                        `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                }, 1000);
            }

            flipMemoryCard(card, cardData) {
                if (card.classList.contains('flipped') || card.classList.contains('matched') || this.memoryGameLocked) return;

                // Immediately flip the card
                card.classList.add('flipped');

                this.flippedCards.push({card, data: cardData});
                this.memoryMoves++;
                document.getElementById('memory-moves').textContent = this.memoryMoves;
                SoundManager.play('cardFlip');
                
                if (this.flippedCards.length === 2) {
                    this.checkMemoryMatch();
                }
            }

            checkMemoryMatch() {
                this.memoryGameLocked = true;
                const [card1, card2] = this.flippedCards;
                const isMatch = card1.data.type === card2.data.type &&
                               card1.data.id === card2.data.id &&
                               card1.data.variant === card2.data.variant;

                if (isMatch) {
                    // Perfect match!
                    SoundManager.play('correct');
                    card1.card.classList.add('matched');
                    card2.card.classList.add('matched');

                    // Animate match based on type
                    const matchAnimation = card1.data.type === 'heart' ? 'cardMatchHeart' : 'cardMatchCarrot';
                    card1.card.style.animation = `${matchAnimation} 0.6s ease-out`;
                    card2.card.style.animation = `${matchAnimation} 0.6s ease-out`;

                    // Update appropriate counter
                    if (card1.data.type === 'heart') {
                        this.memoryHeartMatches++;
                        document.getElementById('memory-hearts').textContent = this.memoryHeartMatches;
                    } else {
                        this.memoryCarrotMatches++;
                        document.getElementById('memory-carrots').textContent = this.memoryCarrotMatches;
                    }

                    // Add particle effect
                    this.createMatchParticles(card1.card, card1.data.type);
                    this.createMatchParticles(card2.card, card1.data.type);

                    setTimeout(() => {
                        card1.card.style.visibility = 'hidden';
                        card2.card.style.visibility = 'hidden';
                        this.memoryGameLocked = false;
                        this.flippedCards = [];
                        this.checkMemoryGameComplete();
                    }, 400);
                } else {
                    // No match
                    SoundManager.play('incorrect');

                    // Add shake animation for wrong matches
                    card1.card.style.animation = 'cardShake 0.5s ease-in-out';
                    card2.card.style.animation = 'cardShake 0.5s ease-in-out';

                    setTimeout(() => {
                        card1.card.classList.remove('flipped');
                        card2.card.classList.remove('flipped');
                        card1.card.style.animation = '';
                        card2.card.style.animation = '';
                        this.memoryGameLocked = false;
                        this.flippedCards = [];
                    }, 600);
                }
            }

            checkMemoryGameComplete() {
                // Count total unique pairs (each pair type counts once when all are matched)
                const totalExpectedPairs = Math.ceil(this.correctHearts / 2) + Math.floor((document.querySelectorAll('.memory-card').length - this.correctHearts) / 2);
                const totalMatchedPairs = this.memoryHeartMatches + this.memoryCarrotMatches;

                if (totalMatchedPairs >= Math.floor(document.querySelectorAll('.memory-card').length / 2)) {
                    clearInterval(this.memoryTimer);
                    this.completeMemoryPuzzle();
                }
            }

            completeMemoryPuzzle() {
                const elapsed = Math.floor((Date.now() - this.memoryStartTime) / 1000);
                const minutes = Math.floor(elapsed / 60);
                const seconds = elapsed % 60;
                const timeString = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                // Calculate memory score based on moves, time, matches, and hints used
                const baseScore = 150;
                const totalCards = document.querySelectorAll('.memory-card').length;
                const expectedPairs = Math.floor(totalCards / 2);
                const movePenalty = Math.max(0, (this.memoryMoves - expectedPairs * 2) * 3);
                const timeBonus = Math.max(0, 300 - elapsed); // Bonus for speed
                const hintPenalty = (3 - this.memoryHints) * 8;
                const matchBonus = (this.memoryHeartMatches + this.memoryCarrotMatches) * 10;
                const memoryScore = Math.max(20, baseScore + matchBonus - movePenalty + timeBonus - hintPenalty);

                document.getElementById('message').textContent =
                    `🎉 Perfect Memory Master! ${this.memoryMoves} moves, ${timeString}, found ${this.memoryHeartMatches} unique heart pairs & ${this.memoryCarrotMatches} special carrot pairs, +${memoryScore} points!`;
                document.getElementById('message').className = 'message correct';

                // Add memory score to total score
                this.score += memoryScore;

                SoundManager.play('levelComplete');
                this.updateDisplay();

                setTimeout(() => {
                    this.nextPuzzle();
                }, 3000);
            }

            useMemoryHint() {
                if (this.memoryHints <= 0 || this.memoryGameLocked) return;

                this.memoryHints--;
                document.getElementById('memory-hints').textContent = this.memoryHints;

                // Find an unmatched heart pair and briefly reveal it
                const unmatchedCards = Array.from(document.querySelectorAll('.memory-card:not(.matched):not(.flipped)'))
                    .filter(card => card.dataset.type === 'heart');

                if (unmatchedCards.length >= 2) {
                    // Find cards with the same ID (same pair)
                    const cardIds = {};
                    unmatchedCards.forEach(card => {
                        const id = card.dataset.id;
                        if (!cardIds[id]) cardIds[id] = [];
                        cardIds[id].push(card);
                    });

                    // Find a pair by grouping by both id and variant
                    const variantGroups = {};
                    unmatchedCards.forEach(card => {
                        const key = `${card.dataset.type}-${card.dataset.id}`;
                        if (!variantGroups[key]) variantGroups[key] = [];
                        variantGroups[key].push(card);
                    });

                    // Find a pair
                    for (const key in variantGroups) {
                        if (variantGroups[key].length >= 2) {
                            const [card1, card2] = variantGroups[key];

                            // Briefly reveal the pair
                            card1.classList.add('hint-reveal');
                            card2.classList.add('hint-reveal');

                            setTimeout(() => {
                                card1.classList.remove('hint-reveal');
                                card2.classList.remove('hint-reveal');
                            }, 1500);

                            SoundManager.play('hint');
                            break;
                        }
                    }
                }

                // Update score penalty
                this.score = Math.max(0, this.score - 5);
                this.updateDisplay();
            }

            shuffleMemoryCards() {
                if (this.memoryGameLocked) return;

                const grid = document.getElementById('memory-grid');
                const cards = Array.from(grid.children);

                // Reset flipped cards
                this.flippedCards.forEach(({card}) => {
                    card.classList.remove('flipped');
                });
                this.flippedCards = [];
                this.memoryGameLocked = false;

                // Shuffle the cards array
                this.shuffleArray(cards);

                // Re-append in new order with animation
                grid.style.animation = 'shuffleGrid 0.5s ease-in-out';
                cards.forEach(card => grid.appendChild(card));

                setTimeout(() => {
                    grid.style.animation = '';
                }, 500);

                SoundManager.play('shuffle');
            }

            createMatchParticles(card, type) {
                const rect = card.getBoundingClientRect();
                const centerX = rect.left + rect.width / 2;
                const centerY = rect.top + rect.height / 2;

                // Create 8 particles
                for (let i = 0; i < 8; i++) {
                    const particle = document.createElement('div');
                    particle.className = 'match-particle';
                    particle.textContent = type === 'heart' ? '💖' : '🥕';
                    particle.style.left = centerX + 'px';
                    particle.style.top = centerY + 'px';

                    // Random direction
                    const angle = (i / 8) * Math.PI * 2;
                    const distance = 60 + Math.random() * 40;
                    const targetX = Math.cos(angle) * distance;
                    const targetY = Math.sin(angle) * distance;

                    particle.style.setProperty('--target-x', targetX + 'px');
                    particle.style.setProperty('--target-y', targetY + 'px');

                    document.body.appendChild(particle);

                    // Remove after animation
                    setTimeout(() => {
                        if (particle.parentNode) {
                            particle.parentNode.removeChild(particle);
                        }
                    }, 1000);
                }
            }

            // 3. SPEED COUNT MODE
            loadSpeedCountMode() {
                const container = document.getElementById('game-display-area');
                container.innerHTML = `
                    <div class="game-title">⚡ Speed Count Mode</div>
                    <p>Hearts will appear quickly! Count them before they disappear!</p>
                    <div id="speed-container" class="speed-container"></div>
                    <button id="start-speed" class="btn btn-primary" style="margin-top: 20px;">
                        <i class="fas fa-play"></i> Start Counting!
                    </button>
                `;
                
                document.getElementById('game-instructions').innerHTML = 
                    'Click start and count the hearts as they quickly appear and disappear!';
                document.getElementById('message').textContent = 
                    `Level ${this.currentPuzzle}: Get ready for speed counting!`;
                document.getElementById('puzzle-instruction').textContent = 'Count the hearts quickly! ⚡';
                
                document.getElementById('start-speed').addEventListener('click', () => {
                    this.startSpeedCount();
                });
                
                // Show input for this mode
                document.getElementById('answer-input').style.display = 'block';
                document.getElementById('submit-btn').style.display = 'block';
            }

            startSpeedCount() {
                const container = document.getElementById('speed-container');
                const startBtn = document.getElementById('start-speed');
                
                startBtn.style.display = 'none';
                container.innerHTML = '';
                
                let heartsShown = 0;
                const totalHearts = this.correctHearts;
                
                const showInterval = setInterval(() => {
                    if (heartsShown >= totalHearts) {
                        clearInterval(showInterval);
                        setTimeout(() => {
                            container.innerHTML = '<p style="padding: 50px; font-size: 1.2em;">How many hearts did you see?</p>';
                        }, 500);
                        return;
                    }
                    
                    const heart = document.createElement('div');
                    heart.className = 'speed-heart';
                    heart.innerHTML = '❤️';
                    heart.style.left = Math.random() * 80 + '%';
                    heart.style.top = Math.random() * 80 + '%';
                    heart.style.color = '#ff6b6b';
                    container.appendChild(heart);
                    
                    // Remove heart after short time
                    setTimeout(() => {
                        if (heart.parentNode) {
                            heart.parentNode.removeChild(heart);
                        }
                    }, 600);
                    
                    heartsShown++;
                    
                }, 400);
            }

            // 4. PATTERN FINDER MODE
            loadPatternFinderMode() {
                const container = document.getElementById('game-display-area');
                container.innerHTML = `
                    <div class="game-title">🔍 Pattern Finder Mode</div>
                    <p>Find the ${this.correctHearts} hearts in the pattern!</p>
                    <div id="pattern-grid" class="pattern-grid"></div>
                `;
                
                this.generatePatternGrid();
                
                document.getElementById('game-instructions').innerHTML = 
                    'Click on the hearts in the pattern! Avoid clicking carrots.';
                document.getElementById('message').textContent = 
                    `Level ${this.currentPuzzle}: Find ${this.correctHearts} hearts in the pattern!`;
                document.getElementById('puzzle-instruction').textContent = 'Find the heart pattern! 🔍';
                
                // Hide input for this mode
                document.getElementById('answer-input').style.display = 'none';
                document.getElementById('submit-btn').style.display = 'none';
            }

            // 5. MATH EQUATIONS MODE
            loadMathEquationsMode() {
                const container = document.getElementById('game-display-area');

                // Generate random values for hearts and carrots
                this.heartValue = Math.floor(Math.random() * 9) + 1; // 1-9
                this.carrotValue = Math.floor(Math.random() * 9) + 1; // 1-9

                // Ensure they're different
                while (this.carrotValue === this.heartValue) {
                    this.carrotValue = Math.floor(Math.random() * 9) + 1;
                }

                // Generate math equation
                this.generateMathEquation();

                container.innerHTML = `
                    <div class="game-title">🧮 Math Equations Mode</div>
                    <div class="math-values-display">
                        <div class="value-item">
                            <span class="value-emoji">❤️</span>
                            <span class="value-equals">=</span>
                            <span class="value-number">${this.heartValue}</span>
                        </div>
                        <div class="value-item">
                            <span class="value-emoji">🥕</span>
                            <span class="value-equals">=</span>
                            <span class="value-number">${this.carrotValue}</span>
                        </div>
                    </div>
                    <div class="math-equation-display">
                        <div class="equation-text">${this.equationText}</div>
                        <div class="equation-visual">${this.equationVisual}</div>
                    </div>
                `;

                document.getElementById('game-instructions').innerHTML =
                    'Solve the math equation using the values shown above!';
                document.getElementById('message').textContent =
                    `Level ${this.currentPuzzle}: Solve the math equation!`;
                document.getElementById('puzzle-instruction').textContent = 'Solve the equation! 🧮';

                // Show input for this mode
                document.getElementById('answer-input').style.display = 'block';
                document.getElementById('submit-btn').style.display = 'block';
            }

            generateMathEquation() {
                const operations = ['+', '-', '*'];
                const operation = operations[Math.floor(Math.random() * operations.length)];

                // Generate random counts for hearts and carrots (1-5)
                const heartCount = Math.floor(Math.random() * 5) + 1;
                const carrotCount = Math.floor(Math.random() * 5) + 1;

                // Calculate the result
                let result;
                switch(operation) {
                    case '+':
                        result = (heartCount * this.heartValue) + (carrotCount * this.carrotValue);
                        break;
                    case '-':
                        // Ensure positive result
                        result = Math.abs((heartCount * this.heartValue) - (carrotCount * this.carrotValue));
                        if (heartCount * this.heartValue < carrotCount * this.carrotValue) {
                            // Swap if needed to ensure positive result
                            [heartCount, carrotCount] = [carrotCount, heartCount];
                        }
                        result = (heartCount * this.heartValue) - (carrotCount * this.carrotValue);
                        break;
                    case '*':
                        result = (heartCount * this.heartValue) * (carrotCount * this.carrotValue);
                        break;
                }

                // Create visual equation
                const heartEmojis = '❤️'.repeat(heartCount);
                const carrotEmojis = '🥕'.repeat(carrotCount);

                this.equationText = `${heartCount}❤️ ${operation} ${carrotCount}🥕 = ?`;
                this.equationVisual = `${heartEmojis} ${operation} ${carrotEmojis} = ?`;

                // Store the correct answer
                this.correctHearts = result;

                console.log(`Math equation: ${this.equationText} = ${result}`);
            }

            generatePatternGrid() {
                const grid = document.getElementById('pattern-grid');
                grid.innerHTML = '';
                
                const gridSize = 4;
                const heartPositions = this.generateHeartPattern(this.correctHearts, gridSize);
                
                for (let row = 0; row < gridSize; row++) {
                    for (let col = 0; col < gridSize; col++) {
                        const cell = document.createElement('div');
                        cell.className = 'pattern-cell';
                        const isHeart = heartPositions.some(pos => pos.row === row && pos.col === col);
                        cell.innerHTML = isHeart ? '❤️' : '🥕';
                        cell.style.color = isHeart ? '#ff6b6b' : '#ffa94d';
                        cell.addEventListener('click', () => this.selectPatternCell(cell, isHeart));
                        grid.appendChild(cell);
                    }
                }
            }

            generateHeartPattern(count, gridSize) {
                const positions = [];
                // Create a simple diagonal pattern
                for (let i = 0; i < count && i < gridSize; i++) {
                    positions.push({ row: i, col: i });
                }
                // Add some random positions if needed
                while (positions.length < count) {
                    const row = Math.floor(Math.random() * gridSize);
                    const col = Math.floor(Math.random() * gridSize);
                    if (!positions.some(pos => pos.row === row && pos.col === col)) {
                        positions.push({ row, col });
                    }
                }
                return positions;
            }

            selectPatternCell(cell, isHeart) {
                if (cell.classList.contains('selected')) return;
                
                cell.classList.add('selected');
                SoundManager.play('select');
                
                if (isHeart) {
                    cell.style.background = '#d4edda';
                    cell.style.borderColor = '#4CAF50';
                    this.correctSelections++;
                    SoundManager.play('correct');
                    
                    if (this.correctSelections === this.correctHearts) {
                        this.completePuzzle();
                    }
                } else {
                    cell.style.background = '#f8d7da';
                    cell.style.borderColor = '#ff6b6b';
                    // Penalty for wrong selection
                    this.score = Math.max(0, this.score - 5);
                    this.updateDisplay();
                    SoundManager.play('incorrect');
                }
            }

            completePuzzle() {
                const pointsEarned = 50 + Math.floor(this.timeLeft * 2);
                this.score += pointsEarned;
                
                document.getElementById('message').textContent =
                    `✅ Perfect! +${pointsEarned} points!`;
                document.getElementById('message').className = 'message correct';
                SoundManager.play('levelComplete');
                
                setTimeout(() => {
                    this.nextPuzzle();
                }, 2000);
            }

            loadFallbackMode() {
                const config = this.levelConfig[this.currentPuzzle];
                this.correctHearts = Math.floor(Math.random() * 
                    (config.maxHearts - config.minHearts + 1)) + config.minHearts;
                
                document.getElementById('api-info').innerHTML = 
                    `<i class="fas fa-exclamation-triangle"></i> API Unavailable - Using <?php echo $game_mode_display; ?> Mode`;
                
                // Use appropriate fallback mode
                if (this.currentGameMode === 'math') {
                    this.loadMathEquationsMode();
                } else {
                this.loadFloatingHeartsMode();
                }
            }

            shuffleArray(array) {
                for (let i = array.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [array[i], array[j]] = [array[j], array[i]];
                }
                return array;
            }

            updateDisplay() {
                document.getElementById('puzzle-number').textContent = this.currentPuzzle;
                document.getElementById('current-score').textContent = this.score;
            }

            setupEventListeners() {
                document.getElementById('submit-btn').onclick = () => {
                    SoundManager.play('click');
                    this.submitAnswer();
                };
                document.getElementById('skip-btn').onclick = () => {
                    SoundManager.play('click');
                    this.score = Math.max(0, this.score - 10);
                    this.nextPuzzle();
                };
                document.getElementById('end-btn').onclick = () => {
                    SoundManager.play('click');
                    this.endGame();
                };
                document.getElementById('restart-btn').onclick = () => {
                    SoundManager.play('click');
                    window.location.reload();
                };
                
                document.getElementById('answer-input').addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        this.submitAnswer();
                    }
                });
            }

            startTimer() {
                const config = this.levelConfig[this.currentPuzzle];
                this.timeLeft = config.time;
                this.updateTimerDisplay();
                
                this.timer = setInterval(() => {
                    this.timeLeft--;
                    this.updateTimerDisplay();
                    
                    if (this.timeLeft <= 0) {
                        this.timeUp();
                    }
                }, 1000);
            }

            updateTimerDisplay() {
                document.getElementById('time-left').textContent = this.timeLeft + 's';
                
                // Play warning sound when time is low
                if (this.timeLeft === 5 || this.timeLeft === 3 || this.timeLeft === 1) {
                    SoundManager.play('timer');
                }
            }

            resetTimer() {
                if (this.timer) {
                    clearInterval(this.timer);
                    this.timer = null;
                }
            }

            timeUp() {
                this.resetTimer();
                document.getElementById('message').textContent =
                    `⏰ Time's up! The correct answer was ${this.correctHearts}`;
                document.getElementById('message').className = 'message incorrect';
                SoundManager.play('timer');
                
                setTimeout(() => {
                    this.nextPuzzle();
                }, 2000);
            }

            submitAnswer() {
                const userAnswer = parseInt(document.getElementById('answer-input').value);
                
                if (isNaN(userAnswer)) {
                    document.getElementById('message').textContent = '❌ Please enter a valid number!';
                    document.getElementById('message').className = 'message incorrect';
                    SoundManager.play('incorrect');
                    return;
                }
                
                this.resetTimer();
                document.getElementById('submit-btn').disabled = true;
                
                if (userAnswer === this.correctHearts) {
                    const config = this.levelConfig[this.currentPuzzle];
                    const timeBonus = Math.floor(this.timeLeft * 3);
                    const levelBonus = this.currentPuzzle * 10;
                    const pointsEarned = 50 + timeBonus + levelBonus;
                    
                    this.score += pointsEarned;
                    
                    document.getElementById('message').textContent =
                        `✅ Perfect! +${pointsEarned} points (50 base + ${timeBonus} time + ${levelBonus} level bonus)`;
                    document.getElementById('message').className = 'message correct';
                    SoundManager.play('correct');
                } else {
                    document.getElementById('message').textContent =
                        `❌ Incorrect! The answer was ${this.correctHearts}. You entered ${userAnswer}`;
                    document.getElementById('message').className = 'message incorrect';
                    SoundManager.play('incorrect');
                }
                
                setTimeout(() => {
                    this.nextPuzzle();
                }, 2000);
            }

            nextPuzzle() {
                // Clear memory game timer if it exists
                if (this.memoryTimer) {
                    clearInterval(this.memoryTimer);
                    this.memoryTimer = null;
                }

                this.currentPuzzle++;
                
                if (this.currentPuzzle > this.totalPuzzles) {
                    this.endGame();
                } else {
                    // Fade out current level
                    const container = document.getElementById('game-display-area');
                    container.classList.add('fade-out');
                    container.classList.remove('fade-in');

                    // Wait for fade-out to complete, then load next puzzle
                    setTimeout(() => {
                    this.loadPuzzle();
                    }, 500);
                }
            }

            async endGame() {
                this.resetTimer();
                // Clear memory game timer if it exists
                if (this.memoryTimer) {
                    clearInterval(this.memoryTimer);
                    this.memoryTimer = null;
                }
                document.getElementById('game-section').style.display = 'none';
                document.getElementById('stats-section').style.display = 'block';
                document.getElementById('final-score').textContent = this.score;
                SoundManager.play('levelComplete');
                
                const levelsCompleted = this.currentPuzzle - 1;
                let message = '';
                
                if (levelsCompleted === 20) {
                    message = `Incredible, <?php echo $username; ?>! You mastered all ${this.totalPuzzles} levels! 🏆`;
                } else if (levelsCompleted >= 15) {
                    message = `Amazing, <?php echo $username; ?>! You completed ${levelsCompleted} out of ${this.totalPuzzles} levels! ⭐`;
                } else if (levelsCompleted >= 10) {
                    message = `Great job, <?php echo $username; ?>! You completed ${levelsCompleted} out of ${this.totalPuzzles} levels! 🎯`;
                } else if (levelsCompleted >= 5) {
                    message = `Good work, <?php echo $username; ?>! You completed ${levelsCompleted} out of ${this.totalPuzzles} levels! 👍`;
                } else {
                    message = `Nice start, <?php echo $username; ?>! You completed ${levelsCompleted} out of ${this.totalPuzzles} levels! 🌱`;
                }
                
                document.getElementById('player-summary').textContent = message;

                // Save score and load leaderboard (non-blocking)
                this.saveScore();
                this.loadLeaderboard();
            }

            async saveScore() {
                try {
                    const response = await fetch('save_score.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `score=${this.score}&level=${this.totalPuzzles}&username=<?php echo $username; ?>`
                    });
                    const result = await response.json();
                    console.log('Score save result:', result);
                } catch (error) {
                    console.error('Error saving score:', error);
                }
            }

            async loadLeaderboard() {
                try {
                    console.log('Loading leaderboard...');

                    // Small delay to ensure score is saved first
                    await new Promise(resolve => setTimeout(resolve, 200));

                    const response = await fetch('get_leaderboard.php');
                    const scores = await response.json();

                    console.log('Scores loaded:', scores);
                    
                    const leaderboardElement = document.getElementById('leaderboard');
                    leaderboardElement.innerHTML = '';
                    
                    if (!scores || scores.length === 0) {
                        const currentAvatar = AvatarManager.getAvatar();
                        leaderboardElement.innerHTML = `
                            <div class="leaderboard-item highlight">
                                <div class="leaderboard-user">
                                    <span class="leaderboard-avatar">${currentAvatar}</span>
                                    <?php echo $username; ?> (You)
                                </div>
                                <div class="leaderboard-score">${this.score} pts</div>
                            </div>
                            <div class="leaderboard-item">
                                <div class="leaderboard-user">No other scores yet! Be the first! 🎯</div>
                            </div>
                        `;
                        return;
                    }
                    
                    scores.forEach((entry, index) => {
                        const item = document.createElement('div');
                        const isCurrentUser = entry.username === '<?php echo $username; ?>';
                        item.className = `leaderboard-item ${isCurrentUser ? 'highlight' : ''}`;

                        let medal = '';
                        if (index === 0) medal = '🥇';
                        else if (index === 1) medal = '🥈';
                        else if (index === 2) medal = '🥉';

                        const userAvatar = entry.avatar || '👤';
                        item.innerHTML = `
                            <div class="leaderboard-rank">${medal} #${index + 1}</div>
                            <div class="leaderboard-user">
                                <span class="leaderboard-avatar">${userAvatar}</span>
                                ${entry.username} ${isCurrentUser ? ' (You)' : ''}
                            </div>
                            <div class="leaderboard-score">${entry.score} pts</div>
                        `;
                        leaderboardElement.appendChild(item);
                    });
                    
                } catch (error) {
                    console.error('Error loading leaderboard:', error);
                    const leaderboardElement = document.getElementById('leaderboard');
                    const currentAvatar = AvatarManager.getAvatar();
                    leaderboardElement.innerHTML = `
                        <div class="leaderboard-item highlight">
                            <div class="leaderboard-user">
                                <span class="leaderboard-avatar">${currentAvatar}</span>
                                <?php echo $username; ?> (You)
                            </div>
                            <div class="leaderboard-score">${this.score} pts</div>
                        </div>
                    `;
                }
            }

            updateLevelInfo() {
                const config = this.levelConfig[this.currentPuzzle];
                const progress = (this.currentPuzzle / this.totalPuzzles) * 100;
                
                document.getElementById('progress-fill').style.width = progress + '%';
                
                let levelClass = '';
                if (this.currentPuzzle <= 4) levelClass = 'level-beginner';
                else if (this.currentPuzzle <= 8) levelClass = 'level-intermediate';
                else if (this.currentPuzzle <= 12) levelClass = 'level-advanced';
                else if (this.currentPuzzle <= 16) levelClass = 'level-expert';
                else levelClass = 'level-master';
                
                const difficultyNames = {
                    easy: '🌱 Easy',
                    medium: '⚡ Medium',
                    hard: '🔥 Hard',
                    expert: '🚀 Expert'
                };
                
                document.getElementById('level-text').innerHTML = 
                    `Level ${this.currentPuzzle}: <span class="level-badge ${levelClass}">${this.getLevelName(this.currentPuzzle)}</span> | 
                    Mode: <?php echo $game_mode_display; ?> | 
                    Difficulty: ${difficultyNames[this.difficulty]}`;
            }

            getLevelName(level) {
                if (level <= 4) return 'Beginner';
                if (level <= 8) return 'Intermediate';
                if (level <= 12) return 'Advanced';
                if (level <= 16) return 'Expert';
                return 'Master';
            }
        }

        // Sound Effects Manager
        class SoundManager {
            static enabled = true;
            static audioContext = null;

            static init() {
                // Initialize AudioContext
                try {
                    this.audioContext = new (window.AudioContext || window.webkitAudioContext)();
                } catch (e) {
                    console.warn('Web Audio API not supported');
                    return;
                }

                // Load saved preference
                const soundEnabled = localStorage.getItem('soundEnabled');
                if (soundEnabled === 'false') {
                    this.enabled = false;
                    this.updateUI();
                }

                // Setup toggle button
                const toggle = document.getElementById('sound-toggle');
                const icon = document.getElementById('sound-icon');
                
                toggle.addEventListener('click', () => {
                    this.enabled = !this.enabled;
                    localStorage.setItem('soundEnabled', this.enabled.toString());
                    this.updateUI();
                    this.play('click');
                });
            }

            static updateUI() {
                const toggle = document.getElementById('sound-toggle');
                const icon = document.getElementById('sound-icon');
                
                if (this.enabled) {
                    icon.classList.remove('fa-volume-mute');
                    icon.classList.add('fa-volume-up');
                    toggle.classList.remove('muted');
                } else {
                    icon.classList.remove('fa-volume-up');
                    icon.classList.add('fa-volume-mute');
                    toggle.classList.add('muted');
                }
            }

            static play(type) {
                if (!this.enabled || !this.audioContext) return;

                const oscillator = this.audioContext.createOscillator();
                const gainNode = this.audioContext.createGain();

                oscillator.connect(gainNode);
                gainNode.connect(this.audioContext.destination);

                switch(type) {
                    case 'correct':
                        // Pleasant ascending tone
                        oscillator.frequency.setValueAtTime(523.25, this.audioContext.currentTime); // C5
                        oscillator.frequency.exponentialRampToValueAtTime(659.25, this.audioContext.currentTime + 0.1); // E5
                        oscillator.frequency.exponentialRampToValueAtTime(783.99, this.audioContext.currentTime + 0.2); // G5
                        oscillator.type = 'sine';
                        gainNode.gain.setValueAtTime(0.3, this.audioContext.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, this.audioContext.currentTime + 0.3);
                        oscillator.start(this.audioContext.currentTime);
                        oscillator.stop(this.audioContext.currentTime + 0.3);
                        break;

                    case 'incorrect':
                        // Low descending tone
                        oscillator.frequency.setValueAtTime(220, this.audioContext.currentTime); // A3
                        oscillator.frequency.exponentialRampToValueAtTime(165, this.audioContext.currentTime + 0.15); // E3
                        oscillator.type = 'sawtooth';
                        gainNode.gain.setValueAtTime(0.2, this.audioContext.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, this.audioContext.currentTime + 0.2);
                        oscillator.start(this.audioContext.currentTime);
                        oscillator.stop(this.audioContext.currentTime + 0.2);
                        break;

                    case 'levelComplete':
                        // Cheerful melody
                        const notes = [523.25, 659.25, 783.99, 1046.50]; // C5, E5, G5, C6
                        notes.forEach((freq, index) => {
                            const osc = this.audioContext.createOscillator();
                            const gain = this.audioContext.createGain();
                            osc.connect(gain);
                            gain.connect(this.audioContext.destination);
                            osc.frequency.value = freq;
                            osc.type = 'sine';
                            gain.gain.setValueAtTime(0, this.audioContext.currentTime);
                            gain.gain.linearRampToValueAtTime(0.2, this.audioContext.currentTime + 0.05);
                            gain.gain.linearRampToValueAtTime(0, this.audioContext.currentTime + 0.2);
                            osc.start(this.audioContext.currentTime + index * 0.1);
                            osc.stop(this.audioContext.currentTime + index * 0.1 + 0.2);
                        });
                        break;

                    case 'gameOver':
                        // Sad descending tone
                        oscillator.frequency.setValueAtTime(392, this.audioContext.currentTime); // G4
                        oscillator.frequency.exponentialRampToValueAtTime(262, this.audioContext.currentTime + 0.4); // C4
                        oscillator.type = 'sine';
                        gainNode.gain.setValueAtTime(0.25, this.audioContext.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, this.audioContext.currentTime + 0.4);
                        oscillator.start(this.audioContext.currentTime);
                        oscillator.stop(this.audioContext.currentTime + 0.4);
                        break;

                    case 'click':
                        // Short click sound
                        oscillator.frequency.value = 800;
                        oscillator.type = 'square';
                        gainNode.gain.setValueAtTime(0.1, this.audioContext.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, this.audioContext.currentTime + 0.05);
                        oscillator.start(this.audioContext.currentTime);
                        oscillator.stop(this.audioContext.currentTime + 0.05);
                        break;

                    case 'timer':
                        // Warning beep
                        oscillator.frequency.value = 600;
                        oscillator.type = 'sine';
                        gainNode.gain.setValueAtTime(0.15, this.audioContext.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, this.audioContext.currentTime + 0.1);
                        oscillator.start(this.audioContext.currentTime);
                        oscillator.stop(this.audioContext.currentTime + 0.1);
                        break;

                    case 'cardFlip':
                        // Quick flip sound
                        oscillator.frequency.value = 400;
                        oscillator.type = 'sine';
                        gainNode.gain.setValueAtTime(0.1, this.audioContext.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, this.audioContext.currentTime + 0.08);
                        oscillator.start(this.audioContext.currentTime);
                        oscillator.stop(this.audioContext.currentTime + 0.08);
                        break;

                    case 'select':
                        // Selection sound
                        oscillator.frequency.value = 500;
                        oscillator.type = 'sine';
                        gainNode.gain.setValueAtTime(0.12, this.audioContext.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, this.audioContext.currentTime + 0.1);
                        oscillator.start(this.audioContext.currentTime);
                        oscillator.stop(this.audioContext.currentTime + 0.1);
                        break;

                    case 'hint':
                        // Hint reveal sound
                        oscillator.frequency.setValueAtTime(800, this.audioContext.currentTime);
                        oscillator.frequency.exponentialRampToValueAtTime(600, this.audioContext.currentTime + 0.3);
                        oscillator.type = 'sine';
                        gainNode.gain.setValueAtTime(0.15, this.audioContext.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, this.audioContext.currentTime + 0.3);
                        oscillator.start(this.audioContext.currentTime);
                        oscillator.stop(this.audioContext.currentTime + 0.3);
                        break;

                    case 'shuffle':
                        // Shuffle sound
                        const shuffleOsc = this.audioContext.createOscillator();
                        const shuffleGain = this.audioContext.createGain();
                        shuffleOsc.connect(shuffleGain);
                        shuffleGain.connect(this.audioContext.destination);
                        shuffleOsc.frequency.value = 300;
                        shuffleOsc.type = 'sawtooth';
                        shuffleGain.gain.setValueAtTime(0.1, this.audioContext.currentTime);
                        shuffleGain.gain.exponentialRampToValueAtTime(0.01, this.audioContext.currentTime + 0.2);
                        shuffleOsc.start(this.audioContext.currentTime);
                        shuffleOsc.stop(this.audioContext.currentTime + 0.2);
                        break;
                }
            }
        }

        // Avatar Manager
        class AvatarManager {
            static avatars = ['👤', '😊', '😎', '🤩', '🥳', '😍', '🤗', '😇', '🤠', '🧙', '🦸', '🧑‍💻', '👨‍🎨', '👩‍🎤', '🎮', '🏆', '💪', '🔥', '⭐', '🌟', '💎', '👑', '🎯', '🎪', '🎨', '🎭', '🤖', '👽', '🐱', '🐶', '🦁', '🐯', '🐼', '🐨', '🦊', '🐺'];
            static currentAvatar = '<?php echo htmlspecialchars($avatar); ?>';

            static init() {
                const avatarElement = document.getElementById('player-avatar');
                const selector = document.getElementById('avatar-selector');
                const closeBtn = document.getElementById('avatar-close');
                const avatarGrid = document.getElementById('avatar-grid');

                // Populate avatar grid
                this.avatars.forEach(avatar => {
                    const option = document.createElement('div');
                    option.className = 'avatar-option';
                    if (avatar === this.currentAvatar) {
                        option.classList.add('selected');
                    }
                    option.textContent = avatar;
                    option.addEventListener('click', () => this.selectAvatar(avatar));
                    avatarGrid.appendChild(option);
                });

                // Open selector
                avatarElement.addEventListener('click', () => {
                    selector.classList.add('active');
                    SoundManager.play('click');
                });

                // Close selector
                closeBtn.addEventListener('click', () => {
                    selector.classList.remove('active');
                    SoundManager.play('click');
                });

                selector.addEventListener('click', (e) => {
                    if (e.target === selector) {
                        selector.classList.remove('active');
                    }
                });
            }

            static async selectAvatar(avatar) {
                this.currentAvatar = avatar;
                document.getElementById('player-avatar').textContent = avatar;
                
                // Update selected state
                document.querySelectorAll('.avatar-option').forEach(opt => {
                    opt.classList.remove('selected');
                    if (opt.textContent === avatar) {
                        opt.classList.add('selected');
                    }
                });

                // Save to server
                try {
                    const response = await fetch('save_avatar.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `avatar=${encodeURIComponent(avatar)}`
                    });
                    const result = await response.json();
                    console.log('Avatar saved:', result);
                } catch (error) {
                    console.error('Error saving avatar:', error);
                }

                SoundManager.play('correct');
                setTimeout(() => {
                    document.getElementById('avatar-selector').classList.remove('active');
                }, 500);
            }

            static getAvatar() {
                return this.currentAvatar;
            }
        }

        // Dark Mode Toggle
        class DarkModeManager {
            static init() {
                const toggle = document.getElementById('dark-mode-toggle');
                const icon = document.getElementById('dark-mode-icon');
                
                // Load saved preference
                const isDark = localStorage.getItem('darkMode') === 'true';
                if (isDark) {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                }
                
                // Toggle dark mode
                toggle.addEventListener('click', () => {
                    const currentTheme = document.documentElement.getAttribute('data-theme');
                    const isDarkMode = currentTheme === 'dark';
                    
                    if (isDarkMode) {
                        document.documentElement.removeAttribute('data-theme');
                        icon.classList.remove('fa-sun');
                        icon.classList.add('fa-moon');
                        localStorage.setItem('darkMode', 'false');
                    } else {
                        document.documentElement.setAttribute('data-theme', 'dark');
                        icon.classList.remove('fa-moon');
                        icon.classList.add('fa-sun');
                        localStorage.setItem('darkMode', 'true');
                    }
                });
            }
        }

        // Start the game
        document.addEventListener('DOMContentLoaded', function() {
            SoundManager.init();
            DarkModeManager.init();
            AvatarManager.init();
            new HeartMasterGame();
        });
    </script>
</body>
</html>