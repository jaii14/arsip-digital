<!-- resources/views/layouts/main.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Arsip Digital LEN</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/script.js') }}" defer></script>
    <style>
        /* CSS Variables for theme colors */
        :root {
            --bg-color: #ffffff;
            --text-color: #222222;
            --header-bg: #ffffff;
            --nav-btn-bg: #ffffff;
            --nav-btn-border: #ddd;
            --nav-btn-hover-bg: rgba(255, 0, 0, 0.1);
            --nav-btn-hover-border: rgba(255, 0, 0, 0.3);
            --dropdown-bg: #ffffff;
            --dropdown-border: #ddd;
            --dropdown-shadow: rgba(0,0,0,0.2);
            --dropdown-hover: #f1f1f1;
            --profile-btn-hover: rgba(0, 0, 0, 0.1);
            --loader-bg: rgba(255, 255, 255, 0.9);
            --loader-text: #333;
            /* Card variables */
            --card-bg: #ffffff;
            --card-hover: #f8f9fa;
            --card-shadow: rgba(0,0,0,0.1);
        }

        /* Dark mode variables */
        .dark-mode {
            --bg-color: #1a1a1a !important;
            --text-color: #e0e0e0 !important;
            --header-bg: #2c3e50 !important;
            --nav-btn-bg: #34495e !important;
            --nav-btn-border: #4a5f7a !important;
            --nav-btn-hover-bg: rgba(52, 152, 219, 0.2) !important;
            --nav-btn-hover-border: #3498db !important;
            --dropdown-bg: #2c3e50 !important;
            --dropdown-border: #4a5f7a !important;
            --dropdown-shadow: rgba(0,0,0,0.5) !important;
            --dropdown-hover: #34495e !important;
            --profile-btn-hover: rgba(52, 152, 219, 0.2) !important;
            --loader-bg: rgba(26, 26, 26, 0.9) !important;
            --loader-text: #3498db !important;
            /* Card variables for dark mode */
            --card-bg: #34495e !important;
            --card-hover: rgba(52, 152, 219, 0.15) !important;
            --card-shadow: rgba(0,0,0,0.3) !important;
        }

        /* Apply theme variables to elements */
        body {
            background-color: var(--bg-color) !important;
            color: var(--text-color) !important;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        header {
            background-color: var(--header-bg) !important;
            transition: background-color 0.3s ease;
            width: 100%;
            position: relative;
            z-index: 100;
        }

        .top-bar {
            background-color: var(--header-bg) !important;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 4px var(--dropdown-shadow);
            width: 100%;
        }

        .header-title {
            color: var(--text-color) !important;
        }

        /* Logo styling */
        .logo {
            filter: brightness(1);
            transition: filter 0.3s ease;
        }

        /* Force dark mode styles with higher specificity */
        body.dark-mode {
            background-color: #1a1a1a !important;
            color: #e0e0e0 !important;
        }

        body.dark-mode header {
            background-color: #2c3e50 !important;
        }

        body.dark-mode .top-bar {
            background-color: #2c3e50 !important;
            border-bottom: 1px solid #4a5f7a;
        }

        body.dark-mode .header-title {
            color: #e0e0e0 !important;
        }

        body.dark-mode .logo {
            filter: brightness(0.9) contrast(1.1);
        }

        /* Ensure all child elements inherit dark theme */
        .dark-mode * {
            border-color: #4a5f7a;
        }

        /* Profile Dropdown Styles - Fixed positioning to avoid scrollbar */
        .profile-dropdown {
            position: relative;
            display: inline-block;
        }

        .profile-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--text-color);
        }

        .profile-btn:hover {
            background-color: var(--profile-btn-hover);
        }

        .profile-image {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--nav-btn-border);
            transition: border-color 0.3s ease;
        }

        .profile-btn:hover .profile-image {
            border-color: #3498db;
        }

        .dropdown-arrow {
            color: var(--text-color);
            font-size: 12px;
            margin-left: 2px;
            margin-right: 15px; /* Moved arrow away from edge */
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 10px; /* Moved dropdown away from edge */
            background-color: var(--dropdown-bg);
            min-width: 180px;
            box-shadow: 0px 8px 16px 0px var(--dropdown-shadow);
            border-radius: 4px;
            z-index: 1000; /* Higher z-index to ensure it's above scrollbar */
            border: 1px solid var(--dropdown-border);
            transition: background-color 0.3s ease;
        }

        .dropdown-content.show {
            display: block;
        }

        /* Hide scrollbar globally - Solution 2 */
        body {
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* Internet Explorer 10+ */
        }
        
        body::-webkit-scrollbar {
            display: none; /* WebKit browsers */
        }
        
        /* Alternative: Custom scrollbar styling (uncomment if you prefer visible but styled scrollbar) */
        /*
        body::-webkit-scrollbar {
            width: 8px;
        }
        
        body::-webkit-scrollbar-track {
            background: var(--bg-color);
        }
        
        body::-webkit-scrollbar-thumb {
            background: var(--nav-btn-border);
            border-radius: 4px;
        }
        
        body::-webkit-scrollbar-thumb:hover {
            background: #3498db;
        }
        
        .dark-mode body::-webkit-scrollbar-track {
            background: #1a1a1a;
        }
        
        .dark-mode body::-webkit-scrollbar-thumb {
            background: #4a5f7a;
        }
        */

        .dropdown-content a,
        .dropdown-content button {
            color: var(--text-color);
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-size: 14px;
            font-family: Arial, sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .dropdown-content a:hover,
        .dropdown-content button:hover {
            background-color: var(--dropdown-hover);
        }

        /* Dark mode toggle button */
        .theme-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--dropdown-border);
        }

        .theme-toggle-btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 15px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s ease;
            position: relative;
            min-width: 60px;
        }

        .theme-toggle-btn:hover {
            background-color: #2980b9;
            transform: scale(1.05);
        }

        .dark-mode .theme-toggle-btn {
            background-color: #2c3e50;
            border: 1px solid #3498db;
        }

        .dark-mode .theme-toggle-btn:hover {
            background-color: #34495e;
        }

        .theme-icon {
            font-size: 14px;
            margin-right: 4px;
        }

        /* Unified button styles for nav-items */
        .nav-btn {
            background-color: var(--nav-btn-bg) !important;
            color: var(--text-color) !important;
            border: 1px solid var(--nav-btn-border) !important;
            padding: 10px 16px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .dark-mode .nav-btn {
            background-color: #34495e !important;
            color: #e0e0e0 !important;
            border: 1px solid #4a5f7a !important;
        }

        .nav-btn:hover {
            background-color: var(--nav-btn-hover-bg) !important;
            text-decoration: none;
            color: var(--text-color) !important;
            border-color: var(--nav-btn-hover-border) !important;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px var(--dropdown-shadow);
        }

        .dark-mode .nav-btn:hover {
            background-color: rgba(52, 152, 219, 0.2) !important;
            color: #e0e0e0 !important;
            border-color: #3498db !important;
        }

        .nav-btn:active {
            transform: translateY(0);
            box-shadow: 0 1px 2px var(--dropdown-shadow);
        }

        .nav-items {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Main content styling - Full width */
        main {
            background-color: var(--bg-color) !important;
            color: var(--text-color) !important;
            transition: background-color 0.3s ease, color 0.3s ease;
            min-height: calc(100vh - 80px);
            width: 100%;
            padding: 0;
            margin: 0;
        }
        
        .dark-mode main {
            background-color: #1a1a1a !important;
            color: #e0e0e0 !important;
        }

        #content {
            background-color: var(--bg-color) !important;
            color: var(--text-color) !important;
            transition: all 0.3s ease;
            width: 100%;
            padding: 0;
            margin: 0;
        }

        .dark-mode #content {
            background-color: #1a1a1a !important;
            color: #e0e0e0 !important;
        }

        /* Menu Section - Full width without margins */
        .menu-section {
            padding: 20px 0;
            background-color: var(--bg-color);
            transition: background-color 0.3s ease;
            width: 100%;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Menu grid styles - 4 cards per row filling full width */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            padding: 15px;
            width: 100%;
            margin: 0;
            box-sizing: border-box;
        }
        
        /* Container to use full width */
        .container {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 0 15px;
            box-sizing: border-box;
        }
        
        /* Responsive grid for smaller screens */
        @media (max-width: 1200px) {
            .menu-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 12px;
                padding: 12px;
            }
            
            .container {
                padding: 0 12px;
            }
        }
        
        @media (max-width: 900px) {
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
                padding: 10px;
            }
            
            .container {
                padding: 0 10px;
            }
        }
        
        @media (max-width: 600px) {
            .menu-grid {
                grid-template-columns: 1fr;
                gap: 15px;
                padding: 15px;
            }
            
            .container {
                padding: 0 15px;
            }
        }

        /* FIXED CARD STYLES - Full width cards without side margins */
        .card-item {
            background: var(--card-bg) !important;
            border-radius: 20px;
            padding: 25px 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid var(--nav-btn-border) !important;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 20px var(--card-shadow);
            text-decoration: none;
            color: var(--text-color) !important;
            min-height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 100%;
            box-sizing: border-box;
        }

        .card-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(52, 152, 219, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .card-item:hover::before {
            left: 100%;
        }

        .card-item:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px var(--card-shadow);
            background: var(--card-hover) !important;
            border-color: #3498db !important;
            text-decoration: none;
            color: var(--text-color) !important;
        }

        /* CRITICAL: Active state to prevent white background on click */
        .card-item:active {
            transform: translateY(-8px) scale(1.01);
            background: var(--card-hover) !important;
            color: var(--text-color) !important;
            text-decoration: none;
        }

        /* Focus state for accessibility */
        .card-item:focus {
            outline: 2px solid #3498db;
            outline-offset: 2px;
            background: var(--card-bg) !important;
            color: var(--text-color) !important;
        }

        /* Visited state for links */
        .card-item:visited {
            color: var(--text-color) !important;
            background: var(--card-bg) !important;
        }

        /* Dark mode specific overrides for cards */
        .dark-mode .card-item {
            background: #34495e !important;
            color: #e0e0e0 !important;
            border-color: #4a5f7a !important;
        }

        .dark-mode .card-item:hover {
            background: rgba(52, 152, 219, 0.15) !important;
            color: #e0e0e0 !important;
        }

        .dark-mode .card-item:active {
            background: rgba(52, 152, 219, 0.15) !important;
            color: #e0e0e0 !important;
        }

        .dark-mode .card-item:focus {
            background: #34495e !important;
            color: #e0e0e0 !important;
        }

        .dark-mode .card-item:visited {
            background: #34495e !important;
            color: #e0e0e0 !important;
        }

        .card-item img {
            width: 200px;
            height: 200px;
            object-fit: contain;
            margin-bottom: 12px;
            transition: all 0.4s ease;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
            flex-shrink: 0;
        }
        
        /* Responsive image sizes */
        @media (max-width: 1200px) {
            .card-item img {
                width: 85px;
                height: 85px;
                margin-bottom: 10px;
            }
            
            .card-item {
                padding: 20px 12px;
                min-height: 170px;
            }
        }
        
        @media (max-width: 900px) {
            .card-item img {
                width: 80px;
                height: 80px;
                margin-bottom: 10px;
            }
            
            .card-item {
                padding: 20px 10px;
                min-height: 160px;
            }
        }
        
        @media (max-width: 600px) {
            .card-item img {
                width: 75px;
                height: 75px;
            }
            
            .card-item {
                padding: 25px 15px;
                min-height: 150px;
            }
        }

        .card-item:hover img {
            transform: scale(1.1) rotate(5deg);
            filter: drop-shadow(0 6px 12px rgba(52, 152, 219, 0.3));
        }

        .card-item p {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-color) !important;
            margin: 0;
            letter-spacing: 0.5px;
            transition: color 0.3s ease;
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            line-height: 1.3;
        }

        .dark-mode .card-item p {
            color: #e0e0e0 !important;
        }
        
        /* Responsive text sizing */
        @media (max-width: 1200px) {
            .card-item p {
                font-size: 13px;
            }
        }
        
        @media (max-width: 900px) {
            .card-item p {
                font-size: 12px;
            }
        }
        
        @media (max-width: 600px) {
            .card-item p {
                font-size: 14px;
            }
        }

        .animate-on-load {
            opacity: 0;
            transform: translateY(50px);
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .animate-on-load:nth-child(2) { animation-delay: 0.1s; }
        .animate-on-load:nth-child(3) { animation-delay: 0.2s; }
        .animate-on-load:nth-child(4) { animation-delay: 0.3s; }
        .animate-on-load:nth-child(5) { animation-delay: 0.4s; }
        .animate-on-load:nth-child(6) { animation-delay: 0.5s; }
        .animate-on-load:nth-child(7) { animation-delay: 0.6s; }
        .animate-on-load:nth-child(8) { animation-delay: 0.7s; }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Card styles for general content */
        .card {
            background-color: var(--card-bg) !important;
            border: 1px solid var(--nav-btn-border) !important;
            border-radius: 12px;
            padding: 25px;
            margin: 20px 0;
            box-shadow: 0 4px 20px var(--card-shadow);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px var(--card-shadow);
            border-color: var(--nav-btn-hover-border);
        }

        .card h2, .card h3, .card h4 {
            color: var(--text-color) !important;
            margin-bottom: 15px;
        }

        .card p, .card span, .card div {
            color: var(--text-color) !important;
            line-height: 1.6;
        }

        /* Menu item styles - also fixed for consistency */
        .menu-item {
            background-color: var(--card-bg) !important;
            border: 1px solid var(--nav-btn-border) !important;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            color: var(--text-color) !important;
            position: relative;
            overflow: hidden;
        }

        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(52, 152, 219, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .menu-item:hover::before {
            left: 100%;
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px var(--dropdown-shadow);
            border-color: var(--nav-btn-hover-border);
            background-color: var(--card-hover) !important;
            color: var(--text-color) !important;
            text-decoration: none;
        }

        .menu-item:active {
            background-color: var(--card-hover) !important;
            color: var(--text-color) !important;
            text-decoration: none;
        }

        .dark-mode .menu-item {
            background-color: #34495e !important;
            border: 1px solid #4a5f7a !important;
            color: #e0e0e0 !important;
        }

        .dark-mode .menu-item:hover {
            background-color: rgba(52, 152, 219, 0.15) !important;
            border-color: #3498db !important;
            color: #e0e0e0 !important;
        }

        .dark-mode .menu-item:active {
            background-color: rgba(52, 152, 219, 0.15) !important;
            color: #e0e0e0 !important;
        }

        .menu-item .icon {
            font-size: 48px;
            margin-bottom: 15px;
            color: #3498db !important;
            transition: transform 0.3s ease;
        }

        .menu-item:hover .icon {
            transform: scale(1.1) rotate(5deg);
        }

        .menu-item h3 {
            margin: 15px 0 10px 0;
            font-size: 20px;
            font-weight: 600;
            color: var(--text-color) !important;
        }

        .dark-mode .menu-item h3 {
            color: #e0e0e0 !important;
        }

        .menu-item p {
            margin: 0;
            font-size: 14px;
            opacity: 0.8;
            color: var(--text-color) !important;
        }

        .dark-mode .menu-item p {
            color: #e0e0e0 !important;
        }

        /* Dashboard stats cards */
        .stat-card {
            background-color: var(--nav-btn-bg);
            border: 1px solid var(--nav-btn-border);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3498db, #2980b9);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .stat-card:hover::after {
            transform: scaleX(1);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px var(--dropdown-shadow);
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #3498db;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-color);
            opacity: 0.8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Form styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--nav-btn-border);
            border-radius: 6px;
            background-color: var(--nav-btn-bg);
            color: var(--text-color);
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-color);
            font-size: 14px;
        }

        /* Button styles */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            text-align: center;
        }

        .btn-primary {
            background-color: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }

        .btn-secondary {
            background-color: var(--nav-btn-bg);
            color: var(--text-color);
            border: 1px solid var(--nav-btn-border);
        }

        .btn-secondary:hover {
            background-color: var(--nav-btn-hover-bg);
            border-color: var(--nav-btn-hover-border);
        }

        /* Table styles */
        .table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--nav-btn-bg);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px var(--dropdown-shadow);
        }

        .table th,
        .table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--nav-btn-border);
            color: var(--text-color);
        }

        .table th {
            background-color: var(--dropdown-hover);
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody tr:hover {
            background-color: var(--dropdown-hover);
            transition: background-color 0.2s ease;
        }

        /* Alert/notification styles */
        .alert {
            padding: 15px 20px;
            border-radius: 6px;
            margin: 15px 0;
            border-left: 4px solid;
            background-color: var(--nav-btn-bg);
            color: var(--text-color);
        }

        .alert-success {
            border-left-color: #27ae60;
            background-color: rgba(39, 174, 96, 0.1);
        }

        .alert-warning {
            border-left-color: #f39c12;
            background-color: rgba(243, 156, 18, 0.1);
        }

        .alert-error {
            border-left-color: #e74c3c;
            background-color: rgba(231, 76, 60, 0.1);
        }

        .dark-mode .alert-success {
            background-color: rgba(39, 174, 96, 0.2);
            border-color: #27ae60;
        }

        .dark-mode .alert-warning {
            background-color: rgba(243, 156, 18, 0.2);
            border-color: #f39c12;
        }

        .dark-mode .alert-error {
            background-color: rgba(231, 76, 60, 0.2);
            border-color: #e74c3c;
        }

        /* Breadcrumb styles */
        .breadcrumb {
            background-color: var(--nav-btn-bg);
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid var(--nav-btn-border);
        }

        .breadcrumb a {
            color: #3498db;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .breadcrumb a:hover {
            color: #2980b9;
            text-decoration: underline;
        }

        .breadcrumb span {
            color: var(--text-color);
            opacity: 0.7;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .nav-btn {
                padding: 8px 12px;
                font-size: 13px;
                margin-right: 5px;
            }
            
            .profile-image {
                width: 28px;
                height: 28px;
            }
            
            .dropdown-content {
                min-width: 160px;
                right: 5px; /* Adjust for mobile */
            }
            
            .dropdown-arrow {
                margin-right: 10px; /* Less margin on mobile */
            }
            
            .card-item {
                padding: 30px 20px; /* Smaller padding on mobile */
            }
        }

        @media (max-width: 480px) {
            .profile-image {
                width: 24px;
                height: 24px;
            }
            
            .dropdown-arrow {
                margin-right: 8px;
            }
            
            .card-item {
                padding: 25px 15px;
            }
        }

        /* Loading animation */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        #loader {
            display: none !important;
        }
        
        #loader.show {
            display: flex !important;
        }

        /* Additional dark mode enforcement */
        .dark-mode {
            background-color: #1a1a1a !important;
        }

        .dark-mode header,
        .dark-mode .top-bar {
            background: #2c3e50 !important;
            background-color: #2c3e50 !important;
        }

        /* Override any external CSS that might be interfering */
        body.dark-mode header[style],
        body.dark-mode .top-bar[style] {
            background: #2c3e50 !important;
            background-color: #2c3e50 !important;
        }

        /* Force override for any inline styles */
        .dark-mode header * {
            color: #e0e0e0 !important;
        }

        .dark-mode .top-bar * {
            color: #e0e0e0 !important;
        }
    </style>
</head>
<body>
    <!-- Top Menu -->
    <header>
        <div class="top-bar">
            <img src="{{ asset('images/logo-len.png') }}" alt="PT LEN" class="logo">
            <div class="header-title" style="font-weight: bold; font-size: 18px; margin-left: 16px; flex-grow: 1;">
                Arsip Digital HC - PT LEN Industri (Persero)
            </div>
            <nav>
                
                <div class="nav-items">
                    <!-- Procedure Button -->
                    <a href="http://prosedur.netlify.app/#services" target="_blank" class="nav-btn">
                        Prosedur
                    </a>

                    <!-- Panduan Button -->
                    <button class="nav-btn" onclick="loadPage('panduan')">
                        Panduan
                    </button>

                    <!-- FAQ Button -->
                    <button class="nav-btn" onclick="loadPage('faq')">
                        FAQ
                    </button>

                    <!-- Profile Dropdown -->
                    <div class="profile-dropdown">
                        <button class="profile-btn" onclick="toggleDropdown()">
                            <img src="{{ asset('images/profile.jpg') }}" alt="Profile" class="profile-image">
                            <span class="dropdown-arrow">▼</span>
                        </button>
                        <div class="dropdown-content" id="profileDropdown">
                            <!-- Dark Mode Toggle -->
                            <div class="theme-toggle">
                                <span style="font-size: 14px; color: var(--text-color);">Mode:</span>
                                <button class="theme-toggle-btn" onclick="toggleDarkMode()" id="themeToggle">
                                    <span class="theme-icon" id="themeIcon">🌙</span>
                                    <span id="themeText">Malam</span>
                                </button>
                            </div>
                            
                            <a href="{{ route('change-password') }}">Ganti Password</a>
                            <form method="POST" action="{{ route('logout') }}" style="margin: 0;" class="logout-form">
                                @csrf
                                <button type="submit" class="logout-btn">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- Konten Utama + Loader -->
    <main id="content-wrapper">
        <div id="loader" style="
            display: none; 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background-color: var(--loader-bg); 
            z-index: 9999; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            font-size: 18px; 
            color: var(--loader-text);
            backdrop-filter: blur(5px);
        ">
            <div style="text-align: center;">
                <div style="
                    width: 50px; 
                    height: 50px; 
                    border: 3px solid var(--nav-btn-border); 
                    border-top: 3px solid #3498db; 
                    border-radius: 50%; 
                    animation: spin 1s linear infinite; 
                    margin: 0 auto 15px;
                "></div>
                <div>Memuat...</div>
            </div>
        </div>
        <div id="content">
            @yield('content')
        </div>
    </main>

    <!-- Auto Logout Script - Hanya untuk user yang sudah login -->
    @auth
    <script>
        (function() {
            // Generate unique tab ID
            let tabId = 'tab_' + Math.random().toString(36).substr(2, 9) + '_' + Date.now();
            let isRefreshing = false;
            let isNavigating = false;

            console.log('Auto logout script dimuat untuk tab:', tabId);

            // Function untuk auto logout
            function performAutoLogout() {
                console.log('Tab ditutup - melakukan auto logout...');
                
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) {
                    console.log('CSRF token tidak ditemukan');
                    return;
                }
                
                const data = new FormData();
                data.append('_token', csrfToken.getAttribute('content'));
                data.append('auto_logout', '1');
                data.append('tab_id', tabId);
                
                // Gunakan sendBeacon untuk reliability
                if (navigator.sendBeacon) {
                    const success = navigator.sendBeacon('/logout', data);
                    console.log('SendBeacon result:', success);
                } else {
                    // Fallback untuk browser lama
                    fetch('/logout', {
                        method: 'POST',
                        body: data,
                        keepalive: true
                    }).catch(err => {
                        console.log('Auto logout gagal:', err);
                    });
                }
            }

            // Deteksi jenis navigasi
            function getNavigationType() {
                if (performance.getEntriesByType) {
                    const navigation = performance.getEntriesByType('navigation')[0];
                    if (navigation) {
                        return navigation.type; // 'reload', 'navigate', 'back_forward'
                    }
                }
                return 'navigate';
            }

            // Event listener untuk beforeunload
            window.addEventListener('beforeunload', function(event) {
                const navType = getNavigationType();
                
                // Skip logout jika refresh
                if (navType === 'reload' || isRefreshing) {
                    console.log('Refresh terdeteksi - tidak logout');
                    return;
                }
                
                // Skip logout jika navigasi internal
                if (isNavigating) {
                    console.log('Navigasi internal - tidak logout');
                    return;
                }
                
                // Jika sampai sini, berarti tab/browser ditutup
                console.log('Tab/browser ditutup - melakukan auto logout');
                performAutoLogout();
            });

            // Event listener untuk pagehide (lebih reliable)
            window.addEventListener('pagehide', function(event) {
                // Skip jika page masuk ke back/forward cache
                if (event.persisted) {
                    console.log('Page masuk cache - tidak logout');
                    return;
                }
                
                // Skip jika refresh atau navigasi
                if (isRefreshing || isNavigating) {
                    return;
                }
                
                console.log('Page hide terdeteksi - melakukan auto logout');
                performAutoLogout();
            });

            // Deteksi refresh saat page load
            window.addEventListener('load', function() {
                if (getNavigationType() === 'reload') {
                    isRefreshing = true;
                    console.log('Page dimuat via refresh');
                }
                
                // Reset flag setelah delay
                setTimeout(() => {
                    isRefreshing = false;
                }, 2000);
            });

            // Track klik pada link internal
            document.addEventListener('click', function(event) {
                const link = event.target.closest('a[href]');
                if (!link) return;
                
                const href = link.getAttribute('href');
                
                // Skip anchor dan javascript links
                if (!href || href.startsWith('#') || href.startsWith('javascript:')) {
                    return;
                }
                
                // Skip link eksternal
                if (href.startsWith('http') && !href.includes(window.location.hostname)) {
                    return;
                }
                
                // Jika link internal, set flag navigating
                if (href.startsWith('/') || href.includes(window.location.hostname)) {
                    console.log('Navigasi internal diklik:', href);
                    isNavigating = true;
                    
                    // Reset flag setelah delay (jika navigasi gagal)
                    setTimeout(() => {
                        isNavigating = false;
                    }, 3000);
                }
            });

            // Track form submission
            document.addEventListener('submit', function(event) {
                const form = event.target;
                console.log('Form disubmit:', form.action);
                isNavigating = true;
                
                // Reset flag setelah delay
                setTimeout(() => {
                    isNavigating = false;
                }, 3000);
            });

            // Track tombol logout manual
            document.addEventListener('DOMContentLoaded', function() {
                const logoutButtons = document.querySelectorAll('.logout-btn, .btn-logout, [data-action="logout"]');
                logoutButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        console.log('Manual logout diklik');
                        isNavigating = true; // Prevent auto logout
                    });
                });
                
                // Track button dengan onclick loadPage
                const navButtons = document.querySelectorAll('.nav-btn[onclick]');
                navButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        console.log('Navigation button diklik');
                        isNavigating = true;
                    });
                });
            });

            // Heartbeat untuk menjaga session (opsional)
            setInterval(function() {
                if (document.visibilityState === 'visible' && !isRefreshing) {
                    fetch('/check-auth', {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    }).then(response => {
                        if (!response.ok) {
                            console.log('Session tidak valid - redirect ke login');
                            window.location.href = '/login';
                        }
                    }).catch(err => {
                        console.log('Heartbeat check gagal:', err);
                    });
                }
            }, 60000); // Check setiap 1 menit

        })();
    </script>
    @endauth

    <script>
        // Toggle dropdown function
        function toggleDropdown() {
            document.getElementById("profileDropdown").classList.toggle("show");
        }

        // Close dropdown when clicking outside
        window.onclick = function(event) {
            if (!event.target.matches('.profile-btn') && 
                !event.target.matches('.profile-btn *') && 
                !event.target.matches('.profile-image') && 
                !event.target.matches('.dropdown-arrow')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }

        // Dark mode toggle function
        function toggleDarkMode() {
            const body = document.body;
            const html = document.documentElement;
            const themeIcon = document.getElementById('themeIcon');
            const themeText = document.getElementById('themeText');
            
            body.classList.toggle('dark-mode');
            html.classList.toggle('dark-mode');
            
            // Force update all elements
            const header = document.querySelector('header');
            const topBar = document.querySelector('.top-bar');
            
            if (body.classList.contains('dark-mode')) {
                themeIcon.textContent = '☀️';
                themeText.textContent = 'Terang';
                localStorage.setItem('darkMode', 'enabled');
                
                // Force header styling
                if (header) {
                    header.style.backgroundColor = '#2c3e50';
                    header.style.background = '#2c3e50';
                }
                if (topBar) {
                    topBar.style.backgroundColor = '#2c3e50';
                    topBar.style.background = '#2c3e50';
                }
                
                // Force body styling
                body.style.backgroundColor = '#1a1a1a';
                body.style.background = '#1a1a1a';
                
            } else {
                themeIcon.textContent = '🌙';
                themeText.textContent = 'Malam';
                localStorage.setItem('darkMode', 'disabled');
                
                // Reset to light mode
                if (header) {
                    header.style.backgroundColor = '';
                    header.style.background = '';
                }
                if (topBar) {
                    topBar.style.backgroundColor = '';
                    topBar.style.background = '';
                }
                
                // Reset body styling
                body.style.backgroundColor = '';
                body.style.background = '';
            }
        }

        // Load saved theme preference
        function loadThemePreference() {
            const savedTheme = localStorage.getItem('darkMode');
            const body = document.body;
            const html = document.documentElement;
            const themeIcon = document.getElementById('themeIcon');
            const themeText = document.getElementById('themeText');
            
            if (savedTheme === 'enabled') {
                body.classList.add('dark-mode');
                html.classList.add('dark-mode');
                themeIcon.textContent = '☀️';
                themeText.textContent = 'Terang';
                
                // Force apply dark styles immediately
                const header = document.querySelector('header');
                const topBar = document.querySelector('.top-bar');
                
                if (header) {
                    header.style.backgroundColor = '#2c3e50';
                    header.style.background = '#2c3e50';
                }
                if (topBar) {
                    topBar.style.backgroundColor = '#2c3e50';
                    topBar.style.background = '#2c3e50';
                }
                
                body.style.backgroundColor = '#1a1a1a';
                body.style.background = '#1a1a1a';
                
            } else {
                themeIcon.textContent = '🌙';
                themeText.textContent = 'Malam';
            }
        }

        // Initialize theme on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadThemePreference();
        });

        // Page loading function
        function loadPage(page) {
            // Show loader
            const loader = document.getElementById('loader');
            loader.classList.add('show');
            document.getElementById('content').style.opacity = '0';
            
            // Simulate loading time and redirect
            setTimeout(function() {
                let url = '';
                
                // Define routes for different pages
                switch(page) {
                    case 'panduan':
                        url = "{{ route('panduan') }}";
                        break;
                    case 'faq':
                        url = "{{ route('faq') }}";
                        break;
                    default:
                        url = "{{ route('home') }}";
                }
                
                window.location.href = url;
            }, 800); // 800ms loading time
        }
    </script>
</body>
</html>