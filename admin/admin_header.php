<?php
// This file should ONLY contain function definitions
// NO direct output, NO HTML, NO includes that produce output
// It MUST be included before any output starts

/**
 * Admin Body Start Component
 * Usage: Call renderAdminHeader('Page Title') first, then renderAdminBodyStart(), then your content, then renderAdminBodyEnd()
 */
function renderAdminBodyStart($bg = 'from-blue-50 to-indigo-50') {
    // Add top padding to account for fixed header height (80px = pt-20)
    // The lg:ml-64 accounts for the fixed sidebar width
    echo '<main class="pt-20 sm:pt-24 p-4 sm:p-6 bg-gradient-to-br ' . htmlspecialchars($bg) . ' min-h-screen">';
}

function renderAdminBodyEnd() {
    echo '</main>';
}

/**
 * Admin Header Component
 * Renders the fixed top navigation bar
 */
function renderAdminHeader($title) {
    // Get database connection from global scope
    global $conn;
    
    // Safely get user ID
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
    
    // Get unread activities count - handle potential errors
    $unread_count = 0;
    if (function_exists('getUnreadActivitiesCount') && $conn) {
        $unread_count = getUnreadActivitiesCount($conn, $user_id);
    }

    // Get current user info with safe defaults
    $username = 'Admin';
    $user_role = 'user';
    $profile_image = '';
    
    if ($user_id > 0 && $conn) {
        $stmt = $conn->prepare("SELECT username, role, profile_image FROM users WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result && $result->num_rows > 0) {
                $user_data = $result->fetch_assoc();
                $username = $user_data['username'] ?? 'Admin';
                $user_role = $user_data['role'] ?? 'user';
                $profile_image = $user_data['profile_image'] ?? '';
            }
            $stmt->close();
        }
    }

    // Output the header HTML
    echo '<header class="fixed top-0 right-0 left-0 lg:left-64 z-50 bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 shadow-lg">
        <div class="px-3 sm:px-4 py-3 sm:py-4">
            <div class="flex items-center justify-between">
                <!-- Left side: Title -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <!-- Hamburger Menu Button (Mobile Only) -->
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 text-white hover:text-blue-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 rounded-lg transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-xl font-bold text-white truncate max-w-[150px] sm:max-w-none">' . htmlspecialchars($title) . '</h1>
                        <p class="text-blue-100 text-xs sm:text-sm hidden sm:block">Admin Dashboard</p>
                    </div>
                </div>
                
                <!-- Right side: Notifications & User -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <!-- Notification Bell -->
                    <div class="relative">
                        <button onclick="toggleNotifications()" class="relative p-2 text-white hover:text-blue-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 rounded-full transition-all duration-300 transform hover:scale-110">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>';
    
    // Notification badge
    if ($unread_count > 0) {
        echo '<span id="notify_count" class="absolute -top-1 -right-1 flex items-center justify-center min-w-[20px] h-5 px-1.5 text-xs font-bold text-white bg-red-500 rounded-full">' . ($unread_count > 99 ? '99+' : $unread_count) . '</span>';
    } else {
        echo '<span id="notify_count" class="hidden absolute -top-1 -right-1 flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-500 rounded-full">0</span>';
    }
    
    echo '          </button>

                        <!-- Notification Dropdown -->
                        <div id="notificationDropdown" class="hidden fixed left-2 right-2 sm:absolute sm:left-auto sm:right-0 sm:top-full sm:mt-2 sm:w-96 bg-white rounded-xl shadow-2xl z-50 border border-gray-200 overflow-hidden mx-auto sm:mx-0">
                            <div class="py-2">
                                <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between bg-gradient-to-r from-blue-50 to-purple-50">
                                    <h3 class="text-sm font-semibold text-gray-900">Recent Activities</h3>
                                    <button onclick="markAllAsRead()" class="text-xs text-blue-600 hover:text-blue-800 font-medium transition-colors duration-200">Mark all as read</button>
                                </div>
                                <div id="notificationList" class="max-h-96 overflow-y-auto">
                                    <div class="px-4 py-8 text-center">
                                        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                                        <p class="mt-2 text-sm text-gray-500">Loading notifications...</p>
                                    </div>
                                </div>
                                <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
                                    <a href="activities.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center justify-center transition-colors duration-200">
                                        <span>View all activities</span>
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Profile Dropdown -->
                    <div class="relative">
                        <button onclick="toggleUserMenu()" class="flex items-center space-x-2 sm:space-x-3 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 rounded-lg p-2 hover:bg-white hover:bg-opacity-10 transition duration-200">
                            <div class="hidden sm:block text-right">
                                <p class="text-sm font-medium text-white">' . htmlspecialchars($username) . '</p>
                                <p class="text-xs text-blue-100">' . date('M j, H:i') . '</p>
                            </div>
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center overflow-hidden">';
    
    // Profile image or default icon
    if (!empty($profile_image)) {
        echo '<img src="../' . htmlspecialchars($profile_image) . '" alt="Profile" class="w-full h-full object-cover">';
    } else {
        echo '<svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>';
    }
    
    echo '              </div>
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- User Menu Dropdown -->
                        <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl z-50 border border-gray-200 overflow-hidden">
                            <div class="py-2">
                                <div class="px-4 py-3 border-b border-gray-200">
                                    <p class="text-sm font-medium text-gray-900">' . htmlspecialchars($username) . '</p>
                                    <p class="text-xs text-gray-500">' . ucfirst(htmlspecialchars($user_role)) . '</p>
                                </div>
                                <a href="profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition duration-200">
                                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Profile
                                </a>';
    
    if ($user_role === 'admin') {
        echo '<a href="settings.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition duration-200">
                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Settings
              </a>';
    }
    
    echo '              <div class="border-t border-gray-200">
                                <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition duration-200">
                                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Sign Out
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>';
    
    // Output the JavaScript separately to avoid PHP parsing issues with backticks
    echo '<script>
        let currentUnreadCount = ' . intval($unread_count) . ';
        
        function toggleNotifications() {
            const dropdown = document.getElementById("notificationDropdown");
            const isHidden = dropdown.classList.contains("hidden");
            
            if (isHidden) {
                loadNotifications();
                dropdown.classList.remove("hidden");
            } else {
                dropdown.classList.add("hidden");
            }
        }

        async function loadNotifications() {
            try {
                const response = await fetch("get_notifications.php");
                const data = await response.json();
                const notificationList = document.getElementById("notificationList");
                notificationList.innerHTML = "";

                if (data.notifications && data.notifications.length > 0) {
                    data.notifications.forEach(notification => {
                        const item = document.createElement("div");
                        item.className = `px-4 py-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer transition-all duration-200 group ${!notification.is_read ? "bg-blue-50 border-l-4 border-l-blue-500" : ""}`;
                        item.setAttribute("data-activity-id", notification.id);
                        
                        const iconClass = getActivityIcon(notification.type);
                        const bgClass = getActivityBg(notification.type);
                        
                        item.innerHTML = `
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 ${bgClass} rounded-full flex items-center justify-center transition-transform duration-200 group-hover:scale-110">
                                        <svg class="w-5 h-5 ${iconClass}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            ${getActivityIconSvg(notification.type)}
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium ${!notification.is_read ? "text-gray-900" : "text-gray-600"} line-clamp-2">${notification.title}</p>
                                            <p class="text-xs text-gray-500 mt-1">${notification.user_name} • ${formatTime(notification.created_at)}</p>
                                        </div>
                                        ${!notification.is_read ? `
                                            <button onclick="markAsRead(${notification.id}); event.stopPropagation();" 
                                                class="flex-shrink-0 p-1 text-blue-600 hover:text-blue-800 hover:bg-blue-100 rounded transition-all duration-200"
                                                title="Mark as read">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </button>
                                        ` : ""}
                                    </div>
                                </div>
                            </div>
                        `;
                        notificationList.appendChild(item);
                    });
                } else {
                    notificationList.innerHTML = `
                        <div class="px-4 py-12 text-center">
                            <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <p class="mt-2 text-gray-500">No recent activities</p>
                        </div>
                    `;
                }
            } catch (error) {
                console.error("Error loading notifications:", error);
                document.getElementById("notificationList").innerHTML = `
                    <div class="px-4 py-8 text-center text-red-500">
                        <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="mt-2">Failed to load notifications</p>
                    </div>
                `;
            }
        }

        function getActivityIcon(type) {
            const icons = {
                comment: "text-blue-600",
                subscriber: "text-green-600",
                contact: "text-purple-600",
                post_like: "text-red-600"
            };
            return icons[type] || "text-gray-600";
        }

        function getActivityBg(type) {
            const backgrounds = {
                comment: "bg-blue-100",
                subscriber: "bg-green-100",
                contact: "bg-purple-100",
                post_like: "bg-red-100"
            };
            return backgrounds[type] || "bg-gray-100";
        }

        function getActivityIconSvg(type) {
            const svgs = {
                comment: \'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>\',
                subscriber: \'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>\',
                contact: \'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>\',
                post_like: \'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>\'
            };
            return svgs[type] || \'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>\';
        }

        function formatTime(timestamp) {
            const date = new Date(timestamp);
            const now = new Date();
            const diff = Math.floor((now - date) / 1000);

            if (diff < 60) return "Just now";
            if (diff < 3600) return Math.floor(diff / 60) + "m ago";
            if (diff < 86400) return Math.floor(diff / 3600) + "h ago";
            if (diff < 604800) return Math.floor(diff / 86400) + "d ago";
            return date.toLocaleDateString("en-US", { month: "short", day: "numeric" });
        }

        async function markAsRead(activityId) {
            try {
                const response = await fetch("mark_notification_read.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: "activity_id=" + activityId
                });

                if (!response.ok) throw new Error("Failed to mark as read");

                updateUnreadCount(-1);
                await loadNotifications();
            } catch (error) {
                console.error("Error marking as read:", error);
            }
        }

        async function markAllAsRead() {
            try {
                const response = await fetch("mark_all_notifications_read.php", { method: "POST" });
                if (!response.ok) throw new Error("Failed to mark all as read");
                
                currentUnreadCount = 0;
                updateUnreadBadge();
                await loadNotifications();
            } catch (error) {
                console.error("Error marking all as read:", error);
            }
        }

        function updateUnreadCount(change) {
            currentUnreadCount = Math.max(0, currentUnreadCount + change);
            updateUnreadBadge();
        }

        function updateUnreadBadge() {
            const badge = document.getElementById("notify_count");
            if (badge) {
                if (currentUnreadCount > 0) {
                    badge.textContent = currentUnreadCount > 99 ? "99+" : currentUnreadCount;
                    badge.classList.remove("hidden");
                } else {
                    badge.classList.add("hidden");
                }
            }
        }

        function toggleUserMenu() {
            const menu = document.getElementById("userMenu");
            menu.classList.toggle("hidden");
        }

        // Close dropdowns when clicking outside
        document.addEventListener("click", function(event) {
            const notificationDropdown = document.getElementById("notificationDropdown");
            const notificationButton = event.target.closest(\'button[onclick="toggleNotifications()"]\');
            
            if (!notificationButton && notificationDropdown && !notificationDropdown.contains(event.target)) {
                notificationDropdown.classList.add("hidden");
            }

            const userMenu = document.getElementById("userMenu");
            const userButton = event.target.closest(\'button[onclick="toggleUserMenu()"]\');
            
            if (!userButton && userMenu && !userMenu.contains(event.target)) {
                userMenu.classList.add("hidden");
            }
        });

        // Auto-refresh notification count every 5 seconds
        function checkNotificationCount() {
            fetch("notifications.php")
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.unread_count !== currentUnreadCount) {
                        const previousCount = currentUnreadCount;
                        currentUnreadCount = data.unread_count;
                        updateUnreadBadge();

                        if (data.unread_count > previousCount && "Notification" in window && Notification.permission === "granted") {
                            const newCount = data.unread_count - previousCount;
                            new Notification("New Activity on Media For Life", {
                                body: "You have " + newCount + " new " + (newCount === 1 ? "activity" : "activities"),
                                icon: "/favicon.ico",
                                tag: "mediaforlife-activity"
                            });
                        }
                    }
                })
                .catch(error => console.error("Error checking notification count:", error));
        }

        if ("Notification" in window && Notification.permission === "default") {
            Notification.requestPermission();
        }

        setInterval(checkNotificationCount, 5000);
    </script>';
}
?>