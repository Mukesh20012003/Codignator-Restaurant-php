<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L'Ambroisie - Premium Interactive Dining & Cart</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,700;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-color: #080b11;
            --sidebar-color: #0d111b;
            --card-color: #121824;
            --border-color: #1f2a3f;
            --accent-color: #d4af37; /* Premium Gold */
            --accent-hover: #f3cf58;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --success-color: #10b981;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.2);
            --shadow-md: 0 4px 20px rgba(0, 0, 0, 0.4);
            --shadow-lg: 0 10px 30px rgba(0, 0, 0, 0.6);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --font-display: 'Playfair Display', Georgia, serif;
            --font-sans: 'Outfit', sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg-color);
            color: var(--text-primary);
            height: 100vh;
            overflow: hidden;
            display: grid;
            grid-template-columns: 280px 1fr 400px;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(8, 11, 17, 0.5);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-color);
        }

        /* Left Sidebar - Brand & Categories */
        .sidebar {
            background-color: var(--sidebar-color);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            padding: 2rem 1.5rem;
            overflow-y: auto;
        }

        .brand {
            margin-bottom: 2.5rem;
            text-align: center;
        }

        .brand-logo {
            font-family: var(--font-display);
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--accent-color);
            letter-spacing: 1px;
            margin-bottom: 0.25rem;
            text-shadow: 0 0 10px rgba(212, 175, 55, 0.2);
        }

        .brand-tagline {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--text-secondary);
        }

        .sidebar-title {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--text-secondary);
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .category-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .category-tab {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.85rem 1.25rem;
            border-radius: 12px;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid transparent;
            color: var(--text-secondary);
            background: transparent;
            width: 100%;
            text-align: left;
        }

        .category-tab:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.03);
            transform: translateX(4px);
        }

        .category-tab.active {
            color: var(--accent-color);
            background: rgba(214, 175, 55, 0.08);
            border-color: rgba(214, 175, 55, 0.2);
            font-weight: 500;
            box-shadow: inset 0 0 8px rgba(214, 175, 55, 0.05);
        }

        .category-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
        }

        .category-tab-name {
            font-size: 0.95rem;
        }

        /* Center Grid - Menu Items list */
        .menu-container {
            padding: 2rem 2.5rem;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            background: radial-gradient(circle at top right, rgba(214, 175, 55, 0.03), transparent 60%);
        }

        .menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
        }

        .menu-title-area h1 {
            font-family: var(--font-display);
            font-size: 2.2rem;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .menu-title-area p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .search-wrapper {
            position: relative;
            width: 320px;
        }

        .search-input {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.75rem;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            background-color: var(--sidebar-color);
            color: var(--text-primary);
            font-family: var(--font-sans);
            font-size: 0.9rem;
            outline: none;
            transition: var(--transition);
        }

        .search-input:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(214, 175, 55, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            pointer-events: none;
        }

        /* Items Grid */
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.75rem;
            margin-bottom: 2rem;
        }

        .menu-item-card {
            background-color: var(--card-color);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
            position: relative;
        }

        .menu-item-card:hover {
            transform: translateY(-6px);
            border-color: rgba(214, 175, 55, 0.3);
            box-shadow: var(--shadow-lg), 0 4px 25px rgba(0, 0, 0, 0.5);
        }

        .card-img-container {
            position: relative;
            height: 180px;
            width: 100%;
            overflow: hidden;
        }

        .card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
            filter: brightness(0.85);
        }

        .menu-item-card:hover .card-img {
            transform: scale(1.08);
            filter: brightness(0.95);
        }

        .card-img-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent 40%, rgba(8, 11, 17, 0.85));
        }

        .category-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            padding: 0.35rem 0.75rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgba(8, 11, 17, 0.75);
            backdrop-filter: blur(4px);
            border: 1px solid var(--border-color);
            color: var(--accent-color);
        }

        .card-content {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            gap: 0.75rem;
        }

        .card-title {
            font-size: 1.15rem;
            font-weight: 600;
            font-family: var(--font-sans);
        }

        .card-desc {
            font-size: 0.85rem;
            color: var(--text-secondary);
            line-height: 1.4;
            flex-grow: 1;
        }

        .size-selector-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-secondary);
            margin-top: 0.5rem;
        }

        .size-variants {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .size-btn {
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid var(--border-color);
            background: transparent;
            color: var(--text-secondary);
            cursor: pointer;
            transition: var(--transition);
        }

        .size-btn:hover {
            color: var(--text-primary);
            border-color: var(--text-secondary);
        }

        .size-btn.active {
            color: var(--bg-color);
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            font-weight: 600;
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--border-color);
            padding-top: 1rem;
            margin-top: auto;
        }

        .card-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--accent-color);
        }

        .add-to-cart-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1rem;
            border-radius: 10px;
            border: none;
            background-color: var(--border-color);
            color: var(--text-primary);
            font-family: var(--font-sans);
            font-weight: 500;
            font-size: 0.85rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .add-to-cart-btn:hover {
            background-color: var(--accent-color);
            color: var(--bg-color);
            box-shadow: 0 0 12px rgba(212, 175, 55, 0.3);
            transform: translateY(-1px);
        }

        /* Right Panel - Cart Summary */
        .cart-panel {
            background-color: var(--sidebar-color);
            border-left: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            height: 100%;
        }

        .cart-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .cart-badge {
            background-color: var(--accent-color);
            color: var(--bg-color);
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
        }

        .cart-items-wrapper {
            flex-grow: 1;
            overflow-y: auto;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        /* Empty Cart State */
        .empty-cart {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 60%;
            text-align: center;
            color: var(--text-secondary);
            gap: 1rem;
            padding: 1rem;
        }

        .empty-cart-icon {
            color: var(--border-color);
            width: 80px;
            height: 80px;
        }

        .empty-cart-title {
            font-size: 1.1rem;
            color: var(--text-primary);
            font-weight: 500;
        }

        .empty-cart-text {
            font-size: 0.85rem;
            max-width: 240px;
            line-height: 1.4;
        }

        /* Cart Item Row */
        .cart-item-row {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid rgba(31, 42, 63, 0.5);
            animation: slideIn 0.3s ease;
        }

        .cart-item-details {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .cart-item-name {
            font-size: 0.95rem;
            font-weight: 600;
            max-width: 70%;
        }

        .cart-item-size-badge {
            display: inline-block;
            font-size: 0.7rem;
            color: var(--accent-color);
            border: 1px solid rgba(214, 175, 55, 0.2);
            padding: 0.1rem 0.4rem;
            border-radius: 4px;
            margin-top: 0.25rem;
            text-transform: uppercase;
        }

        .cart-item-unit-price {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .cart-item-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .qty-adjuster {
            display: flex;
            align-items: center;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: rgba(8, 11, 17, 0.3);
            overflow: hidden;
        }

        .qty-btn {
            background: transparent;
            border: none;
            color: var(--text-primary);
            width: 32px;
            height: 32px;
            cursor: pointer;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .qty-btn:hover {
            background: var(--border-color);
            color: var(--accent-color);
        }

        .qty-val {
            font-size: 0.9rem;
            font-weight: 600;
            width: 30px;
            text-align: center;
        }

        .cart-item-total {
            font-weight: 600;
            color: var(--text-primary);
        }

        .remove-btn {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            padding: 0.25rem;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .remove-btn:hover {
            color: #ef4444;
            background: rgba(239, 68, 68, 0.05);
        }

        /* Summary & Checkout */
        .cart-summary {
            padding: 1.5rem;
            background-color: var(--card-color);
            border-top: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .summary-row.total-row {
            border-top: 1px solid var(--border-color);
            padding-top: 0.85rem;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .summary-row.total-row .value {
            color: var(--accent-color);
        }

        .checkout-btn {
            width: 100%;
            padding: 1rem;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, var(--accent-color), #a1824a);
            color: var(--bg-color);
            font-family: var(--font-sans);
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 0.5rem;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.25);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
        }

        .checkout-btn:hover {
            background: linear-gradient(135deg, var(--accent-hover), var(--accent-color));
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
            transform: translateY(-2px);
        }

        .checkout-btn:active {
            transform: translateY(0);
        }

        /* Success Dialog */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(8, 11, 17, 0.85);
            backdrop-filter: blur(8px);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: var(--transition);
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .modal-content {
            background-color: var(--card-color);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            width: 90%;
            max-width: 480px;
            padding: 2.5rem;
            text-align: center;
            box-shadow: var(--shadow-lg);
            transform: scale(0.9);
            transition: var(--transition);
        }

        .modal-overlay.active .modal-content {
            transform: scale(1);
        }

        .success-icon-wrapper {
            width: 72px;
            height: 72px;
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            border: 2px solid rgba(16, 185, 129, 0.2);
        }

        .modal-title {
            font-family: var(--font-display);
            font-size: 1.8rem;
            margin-bottom: 0.75rem;
        }

        .modal-text {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }

        .modal-details {
            background: rgba(8, 11, 17, 0.4);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1rem;
            text-align: left;
            font-size: 0.9rem;
            margin-bottom: 2rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .modal-detail-row {
            display: flex;
            justify-content: space-between;
        }

        .modal-detail-row .lbl {
            color: var(--text-secondary);
        }

        .modal-detail-row .val {
            font-weight: 600;
        }

        .close-modal-btn {
            padding: 0.8rem 2rem;
            border-radius: 10px;
            border: none;
            background-color: var(--accent-color);
            color: var(--bg-color);
            font-family: var(--font-sans);
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: var(--transition);
            width: 100%;
        }

        .close-modal-btn:hover {
            background-color: var(--accent-hover);
        }

        /* Toast Styling */
        .toast {
            position: fixed;
            bottom: 2rem;
            left: 2rem;
            background-color: var(--card-color);
            border-left: 4px solid var(--accent-color);
            border-right: 1px solid var(--border-color);
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.5rem;
            border-radius: 8px;
            box-shadow: var(--shadow-lg);
            z-index: 2000;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            opacity: 0;
            transform: translateY(20px);
            transition: var(--transition);
            pointer-events: none;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

    <!-- 1. Left Sidebar -->
    <aside class="sidebar">
        <div class="brand">
            <h1 class="brand-logo">L'Ambroisie</h1>
            <div class="brand-tagline">Fine Dining Experience</div>
        </div>
        
        <h2 class="sidebar-title">Categories</h2>
        <ul class="category-list">
            <li>
                <button class="category-tab active" onclick="selectCategory('task3', this)">
                    <span class="category-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </span>
                    <span class="category-tab-name">Task 3 Items</span>
                </button>
            </li>
            <li>
                <button class="category-tab" onclick="selectCategory('all', this)">
                    <span class="category-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </span>
                    <span class="category-tab-name">All Categories</span>
                </button>
            </li>
            <?php foreach ($categories as $category): ?>
                <li>
                    <button class="category-tab" onclick="selectCategory('<?= $category['id'] ?>', this)">
                        <span class="category-icon">
                            <?php if ($category['id'] == 1): // Starters ?>
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"></path>
                                </svg>
                            <?php elseif ($category['id'] == 2): // Soft Drinks ?>
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.99 1.99 0 01-1.44-.6l-5-5a1.99 1.99 0 010-2.8l5-5c.38-.38.89-.6 1.44-.6H17v8z"></path>
                                </svg>
                            <?php elseif ($category['id'] == 3): // Mains ?>
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 2c5.523 0 10 4.477 10 10s-4.477 10-10 10S2 17.523 2 12 6.477 2 12 2z"></path>
                                    <path d="M12 6v6l4 2"></path>
                                </svg>
                            <?php elseif ($category['id'] == 4): // Desserts ?>
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                    <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                </svg>
                            <?php elseif ($category['id'] == 5): // Hot Drinks ?>
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M18 8h1a4 4 0 010 8h-1M2 8h14v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zM6 1v3M10 1v3M14 1v3"></path>
                                </svg>
                            <?php else: ?>
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 3v18M3 12h18"></path>
                                </svg>
                            <?php endif; ?>
                        </span>
                        <span class="category-tab-name"><?= esc($category['name']) ?></span>
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <!-- 2. Center Menu Grid -->
    <main class="menu-container">
        <header class="menu-header">
            <div class="menu-title-area">
                <h1 id="current-category-title">Task 3 Items</h1>
                <p>Select from our curated menu cards below.</p>
            </div>
            
            <div class="search-wrapper">
                <input type="text" id="search-bar" class="search-input" placeholder="Search gourmet menu...">
                <span class="search-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
            </div>
        </header>

        <div class="items-grid">
            <!-- Task 3 Items -->
            <?php 
            $task3Items = [
                ['id' => 't1', 'name' => 'Item 1', 'price' => 10.00, 'img' => 'starters.png', 'cat_name' => 'Task 3 Menu'],
                ['id' => 't2', 'name' => 'Item 2', 'price' => 7.50, 'img' => 'mains.png', 'cat_name' => 'Task 3 Menu'],
                ['id' => 't3', 'name' => 'Item 3', 'price' => 5.00, 'img' => 'desserts.png', 'cat_name' => 'Task 3 Menu'],
                ['id' => 't4', 'name' => 'Item 4', 'price' => 2.50, 'img' => 'drinks.png', 'cat_name' => 'Task 3 Menu'],
                ['id' => 't5', 'name' => 'Item 5', 'price' => 3.00, 'img' => 'drinks.png', 'cat_name' => 'Task 3 Menu'],
            ];
            foreach ($task3Items as $tItem): 
            ?>
                <div class="menu-item-card" 
                     data-category-id="task3" 
                     data-item-id="<?= $tItem['id'] ?>" 
                     data-name="<?= esc(strtolower($tItem['name'])) ?>">
                     
                    <div class="card-img-container">
                        <img class="card-img" src="/images/<?= $tItem['img'] ?>" alt="<?= esc($tItem['name']) ?>">
                        <div class="card-img-overlay"></div>
                        <div class="category-badge"><?= esc($tItem['cat_name']) ?></div>
                    </div>
                    
                    <div class="card-content">
                        <h3 class="card-title"><?= esc($tItem['name']) ?></h3>
                        <p class="card-desc">Assessment Item with 12.5% inclusive VAT.</p>
                        
                        <div class="card-footer">
                            <span class="card-price">
                                £<?= number_format($tItem['price'], 2) ?>
                            </span>
                            
                            <button class="add-to-cart-btn"
                                    data-item-id="<?= $tItem['id'] ?>"
                                    data-item-name="<?= esc($tItem['name']) ?>"
                                    data-variant-id="v_<?= $tItem['id'] ?>"
                                    data-size=""
                                    data-price="<?= $tItem['price'] ?>"
                                    onclick="addToCart(this)">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 5v14M5 12h14"></path>
                                </svg>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Database Menu Items -->
            <?php foreach ($items as $item): ?>
                <?php 
                    $imgName = 'starters.png';
                    if ($item['category_id'] == 2) $imgName = 'drinks.png';
                    elseif ($item['category_id'] == 3) $imgName = 'mains.png';
                    elseif ($item['category_id'] == 4) $imgName = 'desserts.png';
                    elseif ($item['category_id'] == 5) $imgName = 'drinks.png';
                ?>
                <div class="menu-item-card" 
                     data-category-id="<?= $item['category_id'] ?>" 
                     data-item-id="<?= $item['id'] ?>" 
                     data-name="<?= esc(strtolower($item['name'])) ?>">
                     
                    <div class="card-img-container">
                        <img class="card-img" src="/images/<?= $imgName ?>" alt="<?= esc($item['name']) ?>">
                        <div class="card-img-overlay"></div>
                        <div class="category-badge"><?= esc($item['category_name']) ?></div>
                    </div>
                    
                    <div class="card-content">
                        <h3 class="card-title"><?= esc($item['name']) ?></h3>
                        <p class="card-desc">Deliciously crafted using premium, fresh, and hand-selected local ingredients.</p>
                        
                        <?php 
                        $hasMultipleSizes = count($item['variants']) > 1 || (!empty($item['variants'][0]['size']));
                        if ($hasMultipleSizes): 
                        ?>
                            <div class="size-selector-label">Size Option</div>
                            <div class="size-variants">
                                <?php foreach ($item['variants'] as $index => $variant): ?>
                                    <button class="size-btn <?= $index === 0 ? 'active' : '' ?>"
                                            data-variant-id="<?= $variant['id'] ?>"
                                            data-size="<?= esc($variant['size'] ?? '') ?>"
                                            data-price="<?= $variant['price'] ?>"
                                            onclick="selectSize(this)">
                                        <?= esc($variant['size']) ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="card-footer">
                            <span class="card-price" id="price-display-<?= $item['id'] ?>">
                                £<?= number_format($item['variants'][0]['price'], 2) ?>
                            </span>
                            
                            <button class="add-to-cart-btn"
                                    data-item-id="<?= $item['id'] ?>"
                                    data-item-name="<?= esc($item['name']) ?>"
                                    data-variant-id="<?= $item['variants'][0]['id'] ?>"
                                    data-size="<?= esc($item['variants'][0]['size'] ?? '') ?>"
                                    data-price="<?= $item['variants'][0]['price'] ?>"
                                    onclick="addToCart(this)">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 5v14M5 12h14"></path>
                                </svg>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <!-- 3. Right Cart Panel -->
    <section class="cart-panel">
        <header class="cart-header">
            <h2>
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                Current Order
            </h2>
            <span class="cart-badge" id="cart-count">0</span>
        </header>

        <!-- Cart Items List -->
        <div class="cart-items-wrapper">
            <!-- Empty State -->
            <div class="empty-cart" id="empty-cart-state">
                <svg class="empty-cart-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"></path>
                </svg>
                <div class="empty-cart-title">Your Cart is Empty</div>
                <p class="empty-cart-text">Select sizes and add delicious items from the menu card list to start your order.</p>
            </div>
            
            <div id="cart-items" style="display: flex; flex-direction: column; gap: 1.25rem;"></div>
        </div>

        <!-- Cart Summary Footer -->
        <div class="cart-summary" id="cart-summary" style="display: none;">
            <div class="summary-row">
                <span>Base Price (Excl. VAT)</span>
                <span id="summary-base-price">£0.00</span>
            </div>
            <div class="summary-row">
                <span>VAT (12.5% Inclusive)</span>
                <span id="summary-tax">£0.00</span>
            </div>
            <div class="summary-row total-row">
                <span>Total (Incl. VAT)</span>
                <span class="value" id="summary-total">£0.00</span>
            </div>
            
            <button class="checkout-btn" onclick="placeOrder()">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                Place Order
            </button>
        </div>
    </section>

    <!-- Success Order Modal -->
    <div class="modal-overlay" id="success-modal">
        <div class="modal-content">
            <div class="success-icon-wrapper">
                <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    <path d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h3 class="modal-title">Order Placed!</h3>
            <p class="modal-text">Thank you for dining with L'Ambroisie. Your gourmet choices are being prepared.</p>
            
            <div class="modal-details">
                <div class="modal-detail-row">
                    <span class="lbl">Order ID</span>
                    <span class="val" id="modal-order-id">#AMB-9274</span>
                </div>
                <div class="modal-detail-row">
                    <span class="lbl">Base Price</span>
                    <span class="val" id="modal-base-price">£0.00</span>
                </div>
                <div class="modal-detail-row">
                    <span class="lbl">VAT (12.5% Incl.)</span>
                    <span class="val" id="modal-tax">£0.00</span>
                </div>
                <div class="modal-detail-row" style="border-top: 1px solid var(--border-color); padding-top: 0.5rem; margin-top: 0.25rem;">
                    <span class="lbl" style="color: var(--text-primary);">Total Paid</span>
                    <span class="val" style="color: var(--accent-color); font-size: 1.1rem;" id="modal-total">£0.00</span>
                </div>
            </div>
            
            <button class="close-modal-btn" onclick="closeModal()">Start New Order</button>
        </div>
    </div>

    <!-- Notification Toast -->
    <div class="toast" id="toast-notify">
        <svg width="20" height="20" fill="none" stroke="var(--accent-color)" stroke-width="2" viewBox="0 0 24 24">
            <path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
        </svg>
        <span id="toast-message">Item added to cart!</span>
    </div>

    <!-- Script Logic -->
    <script>
        // Core State
        let cart = {}; // VariantID -> { itemId, name, size, price, qty }
        let activeCategory = 'task3'; // Default active category is task3
        let searchQuery = '';
        let toastTimeout = null;

        // Size Variant Selection
        function selectSize(btn) {
            const parentCard = btn.closest('.menu-item-card');
            const itemId = parentCard.getAttribute('data-item-id');
            const price = parseFloat(btn.getAttribute('data-price'));
            const size = btn.getAttribute('data-size');
            const variantId = btn.getAttribute('data-variant-id');
            
            // Toggle active styling
            parentCard.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            // Update card price display
            const priceDisplay = parentCard.querySelector(`#price-display-${itemId}`);
            priceDisplay.textContent = `£${price.toFixed(2)}`;
            
            // Update Add to Cart button attributes
            const addBtn = parentCard.querySelector('.add-to-cart-btn');
            addBtn.setAttribute('data-variant-id', variantId);
            addBtn.setAttribute('data-size', size);
            addBtn.setAttribute('data-price', price);
        }

        // Add to Cart
        function addToCart(btn) {
            const itemId = btn.getAttribute('data-item-id');
            const itemName = btn.getAttribute('data-item-name');
            const variantId = btn.getAttribute('data-variant-id');
            const size = btn.getAttribute('data-size');
            const price = parseFloat(btn.getAttribute('data-price'));
            
            const key = variantId; // Unique key is variant ID
            
            if (cart[key]) {
                cart[key].qty += 1;
            } else {
                cart[key] = {
                    itemId: itemId,
                    variantId: variantId,
                    name: itemName,
                    size: size,
                    price: price,
                    qty: 1
                };
            }
            
            updateCartUI();
            
            const labelSize = size ? ` (${size})` : '';
            showToast(`Added ${itemName}${labelSize} to your order.`);
        }

        // Change Quantity
        function changeQty(key, delta) {
            if (!cart[key]) return;
            
            cart[key].qty += delta;
            
            if (cart[key].qty <= 0) {
                delete cart[key];
            }
            
            updateCartUI();
        }

        // Remove Item Variant Entirely
        function removeItem(key) {
            if (cart[key]) {
                delete cart[key];
                updateCartUI();
            }
        }

        // Render Cart Details & Compute Sums
        function updateCartUI() {
            const cartContainer = document.getElementById('cart-items');
            const emptyState = document.getElementById('empty-cart-state');
            const summaryContainer = document.getElementById('cart-summary');
            const cartCountElement = document.getElementById('cart-count');
            
            cartContainer.innerHTML = '';
            
            const keys = Object.keys(cart);
            let totalInclTax = 0;
            let totalItemsCount = 0;
            
            if (keys.length === 0) {
                emptyState.style.display = 'flex';
                summaryContainer.style.display = 'none';
                cartCountElement.textContent = '0';
                return;
            }
            
            emptyState.style.display = 'none';
            summaryContainer.style.display = 'flex';
            
            keys.forEach(key => {
                const item = cart[key];
                const rowTotal = item.price * item.qty;
                totalInclTax += rowTotal;
                totalItemsCount += item.qty;
                
                const itemDiv = document.createElement('div');
                itemDiv.className = 'cart-item-row';
                itemDiv.innerHTML = `
                    <div class="cart-item-details">
                        <div>
                            <div class="cart-item-name">${escapeHtml(item.name)}</div>
                            ${item.size ? `<span class="cart-item-size-badge">${escapeHtml(item.size)}</span>` : ''}
                        </div>
                        <div class="cart-item-total">£${rowTotal.toFixed(2)}</div>
                    </div>
                    <div class="cart-item-controls">
                        <div class="cart-item-unit-price">£${item.price.toFixed(2)} each</div>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div class="qty-adjuster">
                                <button class="qty-btn" onclick="changeQty('${key}', -1)">−</button>
                                <span class="qty-val">${item.qty}</span>
                                <button class="qty-btn" onclick="changeQty('${key}', 1)">+</button>
                            </div>
                            <button class="remove-btn" onclick="removeItem('${key}')" title="Remove Item">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                `;
                cartContainer.appendChild(itemDiv);
            });
            
            // Tax Calculations
            // Total Incl. Tax is the sum of items' prices.
            // Tax Rate is 12.5% inclusive -> Tax Amount = Total * (12.5 / 112.5) = Total / 9.
            // Base Price = Total - Tax Amount.
            const taxAmount = totalInclTax / 9;
            const basePrice = totalInclTax - taxAmount;
            
            document.getElementById('summary-base-price').textContent = `£${basePrice.toFixed(2)}`;
            document.getElementById('summary-tax').textContent = `£${taxAmount.toFixed(2)}`;
            document.getElementById('summary-total').textContent = `£${totalInclTax.toFixed(2)}`;
            cartCountElement.textContent = totalItemsCount;
        }

        // Category Filtering
        function selectCategory(catId, element) {
            activeCategory = catId.toString();
            
            // Toggle active styling
            document.querySelectorAll('.category-tab').forEach(tab => tab.classList.remove('active'));
            element.classList.add('active');
            
            // Update current category title
            const titleElement = document.getElementById('current-category-title');
            titleElement.textContent = element.querySelector('.category-tab-name').textContent;
            
            filterMenu();
        }

        // Filter Menu based on active category and search
        function filterMenu() {
            const cards = document.querySelectorAll('.menu-item-card');
            
            cards.forEach(card => {
                const cardCatId = card.getAttribute('data-category-id').toString();
                const cardName = card.getAttribute('data-name');
                
                const matchesCategory = (activeCategory === 'all' || cardCatId === activeCategory);
                const matchesSearch = cardName.includes(searchQuery);
                
                if (matchesCategory && matchesSearch) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Search Input listener
        document.getElementById('search-bar').addEventListener('input', (e) => {
            searchQuery = e.target.value.toLowerCase().trim();
            filterMenu();
        });

        // Toast Messages
        function showToast(message) {
            const toast = document.getElementById('toast-notify');
            const toastText = document.getElementById('toast-message');
            
            toastText.textContent = message;
            toast.classList.add('show');
            
            if (toastTimeout) {
                clearTimeout(toastTimeout);
            }
            
            toastTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Place Order - Checkout simulation
        function placeOrder() {
            const keys = Object.keys(cart);
            if (keys.length === 0) return;
            
            let totalInclTax = 0;
            keys.forEach(key => {
                const item = cart[key];
                totalInclTax += item.price * item.qty;
            });
            
            const taxAmount = totalInclTax / 9;
            const basePrice = totalInclTax - taxAmount;
            
            // Populating success details
            const randomOrderId = `#AMB-${Math.floor(1000 + Math.random() * 9000)}`;
            document.getElementById('modal-order-id').textContent = randomOrderId;
            document.getElementById('modal-base-price').textContent = `£${basePrice.toFixed(2)}`;
            document.getElementById('modal-tax').textContent = `£${taxAmount.toFixed(2)}`;
            document.getElementById('modal-total').textContent = `£${totalInclTax.toFixed(2)}`;
            
            // Show Modal
            document.getElementById('success-modal').classList.add('active');
        }

        // Close Modal & Reset Cart
        function closeModal() {
            document.getElementById('success-modal').classList.remove('active');
            cart = {};
            updateCartUI();
        }

        // Helper to escape HTML characters
        function escapeHtml(text) {
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Initialize state on page load
        window.addEventListener('DOMContentLoaded', () => {
            filterMenu();
        });
    </script>
</body>
</html>
