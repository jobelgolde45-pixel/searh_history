<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search History API Dashboard</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-dark: #3a56d4;
            --secondary-color: #7209b7;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #4cc9f0;
            --warning-color: #f72585;
            --border-color: #e9ecef;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --hover-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: #f5f7fb;
            color: var(--dark-color);
            line-height: 1.6;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        
        h1 {
            font-size: 2.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .subtitle {
            color: #6c757d;
            font-size: 1.1rem;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .api-status {
            display: inline-flex;
            align-items: center;
            background-color: #e7f7ef;
            color: #0a8150;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.9rem;
            margin-top: 1rem;
        }
        
        .api-status::before {
            content: '';
            display: inline-block;
            width: 8px;
            height: 8px;
            background-color: #0a8150;
            border-radius: 50%;
            margin-right: 0.5rem;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        
        .dashboard {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        @media (max-width: 900px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
        }
        
        .card {
            background-color: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        
        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--primary-color);
            display: flex;
            align-items: center;
        }
        
        .card-title i {
            margin-right: 0.5rem;
        }
        
        .form-group {
            margin-bottom: 1.2rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #495057;
        }
        
        input, textarea, select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-family: 'Instrument Sans', sans-serif;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.5rem;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-family: 'Instrument Sans', sans-serif;
            font-weight: 500;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }
        
        .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .btn i {
            margin-right: 0.5rem;
        }
        
        .btn-success {
            background-color: var(--success-color);
        }
        
        .btn-success:hover {
            background-color: #3db5d8;
        }
        
        .btn-warning {
            background-color: var(--warning-color);
        }
        
        .btn-warning:hover {
            background-color: #e11575;
        }
        
        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .btn-group .btn {
            flex: 1;
        }
        
        .history-container {
            margin-top: 2rem;
        }
        
        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .search-box {
            display: flex;
            gap: 0.5rem;
            max-width: 400px;
        }
        
        .search-box input {
            flex: 1;
        }
        
        .history-list {
            background-color: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }
        
        .history-item {
            display: grid;
            grid-template-columns: 1fr 2fr 1fr auto;
            gap: 1rem;
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            align-items: center;
        }
        
        .history-item:last-child {
            border-bottom: none;
        }
        
        .history-item:hover {
            background-color: #f8f9fa;
        }
        
        @media (max-width: 768px) {
            .history-item {
                grid-template-columns: 1fr;
                gap: 0.5rem;
            }
            
            .history-actions {
                display: flex;
                justify-content: flex-end;
                margin-top: 0.5rem;
            }
        }
        
        .history-term {
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .history-context {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .history-user {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background-color: var(--primary-color);
            color: white;
            border-radius: 50%;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .history-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: none;
            transition: background-color 0.2s;
        }
        
        .edit-btn {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
        }
        
        .edit-btn:hover {
            background-color: rgba(67, 97, 238, 0.2);
        }
        
        .delete-btn {
            background-color: rgba(247, 37, 133, 0.1);
            color: var(--warning-color);
        }
        
        .delete-btn:hover {
            background-color: rgba(247, 37, 133, 0.2);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #dee2e6;
        }
        
        .endpoint-info {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-top: 2rem;
        }
        
        @media (max-width: 768px) {
            .endpoint-info {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        .endpoint-card {
            background-color: white;
            border-radius: 8px;
            padding: 1.2rem;
            box-shadow: var(--card-shadow);
        }
        
        .endpoint-method {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.8rem;
            margin-bottom: 0.8rem;
        }
        
        .method-get {
            background-color: #d1e7dd;
            color: #0a8150;
        }
        
        .method-post {
            background-color: #cfe2ff;
            color: #084298;
        }
        
        .method-put {
            background-color: #fff3cd;
            color: #997404;
        }
        
        .method-delete {
            background-color: #f8d7da;
            color: #842029;
        }
        
        .endpoint-path {
            font-family: monospace;
            font-size: 0.9rem;
            color: var(--dark-color);
            word-break: break-all;
        }
        
        .endpoint-desc {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 0.5rem;
        }
        
        .response-panel {
            margin-top: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }
        
        .response-header {
            padding: 1rem 1.5rem;
            background-color: #f8f9fa;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .response-content {
            padding: 1.5rem;
            max-height: 300px;
            overflow-y: auto;
            font-family: monospace;
            font-size: 0.9rem;
            white-space: pre-wrap;
        }
        
        .success-badge {
            background-color: #d1e7dd;
            color: #0a8150;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .error-badge {
            background-color: #f8d7da;
            color: #842029;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(67, 97, 238, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary-color);
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        footer {
            text-align: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Search History API Dashboard</h1>
            <p class="subtitle">A modern interface to visualize and test all search history API endpoints. Create, read, update, and delete search history entries with real-time feedback.</p>
            <div class="api-status">
                <span>API Connected</span>
            </div>
        </header>
        
        <div class="dashboard">
            <!-- Create Search History Card -->
            <div class="card">
                <h2 class="card-title">
                    <i class="fas fa-plus-circle"></i> Create New Search
                </h2>
                <form id="createForm">
                    <div class="form-group">
                        <label for="user_id">User ID (optional)</label>
                        <input type="number" id="user_id" name="user_id" placeholder="Enter user ID (e.g., 1, 2, 3)">
                    </div>
                    <div class="form-group">
                        <label for="search_term">Search Term *</label>
                        <input type="text" id="search_term" name="search_term" placeholder="What are you searching for?" required>
                    </div>
                    <div class="form-group">
                        <label for="context">Context (optional)</label>
                        <input type="text" id="context" name="context" placeholder="e.g., products, users, articles">
                    </div>
                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> Create Search History
                    </button>
                </form>
            </div>
            
            <!-- Update Search History Card -->
            <div class="card">
                <h2 class="card-title">
                    <i class="fas fa-edit"></i> Update Search Entry
                </h2>
                <form id="updateForm">
                    <div class="form-group">
                        <label for="update_id">Search Entry ID</label>
                        <input type="number" id="update_id" name="id" placeholder="Enter ID to update" required>
                    </div>
                    <div class="form-group">
                        <label for="update_search_term">Search Term</label>
                        <input type="text" id="update_search_term" name="search_term" placeholder="Updated search term">
                    </div>
                    <div class="form-group">
                        <label for="update_context">Context</label>
                        <input type="text" id="update_context" name="context" placeholder="Updated context">
                    </div>
                    <div class="btn-group">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-sync-alt"></i> Update Entry
                        </button>
                        <button type="button" id="fetchBtn" class="btn">
                            <i class="fas fa-search"></i> Find Entry
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Search and Filter Section -->
        <div class="history-container">
            <div class="history-header">
                <h2 class="card-title">
                    <i class="fas fa-history"></i> Search History
                </h2>
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Filter search history...">
                    <button id="refreshBtn" class="btn">
                        <i class="fas fa-redo-alt"></i> Refresh
                    </button>
                </div>
            </div>
            
            <div class="history-list" id="historyList">
                <!-- History items will be loaded here -->
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <h3>No search history yet</h3>
                    <p>Create your first search entry to get started</p>
                </div>
            </div>
        </div>
        
        <!-- API Endpoints Info -->
        <div class="endpoint-info">
            <div class="endpoint-card">
                <div class="endpoint-method method-get">GET</div>
                <div class="endpoint-path">/search-histories</div>
                <div class="endpoint-desc">Retrieve all search history entries</div>
            </div>
            <div class="endpoint-card">
                <div class="endpoint-method method-post">POST</div>
                <div class="endpoint-path">/search-histories</div>
                <div class="endpoint-desc">Create a new search history entry</div>
            </div>
            <div class="endpoint-card">
                <div class="endpoint-method method-put">PUT</div>
                <div class="endpoint-path">/search-histories/{id}</div>
                <div class="endpoint-desc">Update a specific search history entry</div>
            </div>
            <div class="endpoint-card">
                <div class="endpoint-method method-delete">DELETE</div>
                <div class="endpoint-path">/search-histories/{id}</div>
                <div class="endpoint-desc">Delete a specific search history entry</div>
            </div>
        </div>
        
        <!-- API Response Panel -->
        <div class="response-panel">
            <div class="response-header">
                <h3>API Response</h3>
                <div id="responseStatus" class="success-badge">Ready</div>
            </div>
            <div class="response-content" id="responseContent">
                // Response will appear here
            </div>
        </div>
        
        <footer>
            <p>Search History API Dashboard &copy; 2023 | Built with Laravel API</p>
        </footer>
    </div>
    
    <script>
        // Base API URL
        const API_BASE_URL = window.location.origin + '/api';
        
        // DOM Elements
        const createForm = document.getElementById('createForm');
        const updateForm = document.getElementById('updateForm');
        const fetchBtn = document.getElementById('fetchBtn');
        const refreshBtn = document.getElementById('refreshBtn');
        const searchInput = document.getElementById('searchInput');
        const historyList = document.getElementById('historyList');
        const responseContent = document.getElementById('responseContent');
        const responseStatus = document.getElementById('responseStatus');
        
        // Initial load of search history
        document.addEventListener('DOMContentLoaded', loadSearchHistory);
        
        // Create new search history
        createForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                user_id: document.getElementById('user_id').value || null,
                search_term: document.getElementById('search_term').value,
                context: document.getElementById('context').value || null
            };
            
            try {
                showLoading('Creating search history...');
                
                const response = await fetch(`${API_BASE_URL}/search-histories`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    showResponse('Search history created successfully!', data, true);
                    createForm.reset();
                    loadSearchHistory();
                } else {
                    showResponse('Error creating search history', data, false);
                }
            } catch (error) {
                showResponse('Network error: ' + error.message, null, false);
            }
        });
        
        // Fetch specific entry for updating
        fetchBtn.addEventListener('click', async function() {
            const id = document.getElementById('update_id').value;
            
            if (!id) {
                showResponse('Please enter an ID to fetch', null, false);
                return;
            }
            
            try {
                showLoading(`Fetching entry with ID: ${id}...`);
                
                const response = await fetch(`${API_BASE_URL}/search-histories/${id}`);
                
                if (response.status === 404) {
                    showResponse(`Entry with ID ${id} not found`, null, false);
                    return;
                }
                
                const data = await response.json();
                
                if (response.ok) {
                    document.getElementById('update_search_term').value = data.search_term || '';
                    document.getElementById('update_context').value = data.context || '';
                    showResponse('Entry fetched successfully', data, true);
                } else {
                    showResponse('Error fetching entry', data, false);
                }
            } catch (error) {
                showResponse('Network error: ' + error.message, null, false);
            }
        });
        
        // Update search history
        updateForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const id = document.getElementById('update_id').value;
            
            if (!id) {
                showResponse('Please enter an ID to update', null, false);
                return;
            }
            
            const formData = {};
            
            const searchTerm = document.getElementById('update_search_term').value;
            const context = document.getElementById('update_context').value;
            
            if (searchTerm) formData.search_term = searchTerm;
            if (context) formData.context = context;
            
            if (Object.keys(formData).length === 0) {
                showResponse('No fields to update', null, false);
                return;
            }
            
            try {
                showLoading(`Updating entry with ID: ${id}...`);
                
                const response = await fetch(`${API_BASE_URL}/search-histories/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    showResponse('Entry updated successfully', data, true);
                    loadSearchHistory();
                } else {
                    showResponse('Error updating entry', data, false);
                }
            } catch (error) {
                showResponse('Network error: ' + error.message, null, false);
            }
        });
        
        // Refresh history list
        refreshBtn.addEventListener('click', loadSearchHistory);
        
        // Filter history list
        searchInput.addEventListener('input', function() {
            const filterText = this.value.toLowerCase();
            const items = document.querySelectorAll('.history-item');
            
            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(filterText) ? 'grid' : 'none';
            });
            
            // Show empty state if all items are hidden
            const visibleItems = document.querySelectorAll('.history-item[style*="display: grid"]');
            const emptyState = document.querySelector('.empty-state');
            
            if (visibleItems.length === 0 && items.length > 0) {
                if (!emptyState) {
                    const emptyDiv = document.createElement('div');
                    emptyDiv.className = 'empty-state';
                    emptyDiv.innerHTML = `
                        <i class="fas fa-search"></i>
                        <h3>No matching results</h3>
                        <p>Try a different search term</p>
                    `;
                    historyList.appendChild(emptyDiv);
                }
            } else if (emptyState && visibleItems.length > 0) {
                emptyState.remove();
            }
        });
        
        // Load search history from API
        async function loadSearchHistory() {
            try {
                showLoading('Loading search history...');
                
                const response = await fetch(`${API_BASE_URL}/search-histories`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                
                if (response.ok) {
                    renderHistoryList(data);
                    showResponse(`Loaded ${data.length} search history entries`, data, true);
                } else {
                    showResponse('Error loading search history', data, false);
                }
            } catch (error) {
                showResponse('Network error: ' + error.message, null, false);
                renderHistoryList([]);
            }
        }
        
        // Render the history list
        function renderHistoryList(history) {
            historyList.innerHTML = '';
            
            if (history.length === 0) {
                historyList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-search"></i>
                        <h3>No search history yet</h3>
                        <p>Create your first search entry to get started</p>
                    </div>
                `;
                return;
            }
            
            // Sort by latest first
            history.sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0));
            
            history.forEach(item => {
                const historyItem = document.createElement('div');
                historyItem.className = 'history-item';
                historyItem.dataset.id = item.id;
                
                historyItem.innerHTML = `
                    <div class="history-user">${item.user_id ? `U${item.user_id}` : 'GUEST'}</div>
                    <div>
                        <div class="history-term">${escapeHtml(item.search_term)}</div>
                        <div class="history-context">${item.context ? escapeHtml(item.context) : 'No context'}</div>
                    </div>
                    <div>ID: ${item.id}</div>
                    <div class="history-actions">
                        <button class="action-btn edit-btn" onclick="editEntry(${item.id})" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn delete-btn" onclick="deleteEntry(${item.id})" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `;
                
                historyList.appendChild(historyItem);
            });
        }
        
        // Edit entry - populate update form
        function editEntry(id) {
            document.getElementById('update_id').value = id;
            fetchBtn.click();
        }
        
        // Delete entry
        async function deleteEntry(id) {
            if (!confirm(`Are you sure you want to delete entry #${id}?`)) {
                return;
            }
            
            try {
                showLoading(`Deleting entry with ID: ${id}...`);
                
                const response = await fetch(`${API_BASE_URL}/search-histories/${id}`, {
                    method: 'DELETE'
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    showResponse('Entry deleted successfully', data, true);
                    loadSearchHistory();
                } else {
                    showResponse('Error deleting entry', data, false);
                }
            } catch (error) {
                showResponse('Network error: ' + error.message, null, false);
            }
        }
        
        // Show API response
        function showResponse(message, data, success) {
            responseStatus.textContent = success ? 'Success' : 'Error';
            responseStatus.className = success ? 'success-badge' : 'error-badge';
            
            let responseText = `// ${message}\n\n`;
            
            if (data) {
                responseText += JSON.stringify(data, null, 2);
            }
            
            responseContent.textContent = responseText;
        }
        
        // Show loading state
        function showLoading(message) {
            responseStatus.innerHTML = '<div class="loading"></div>';
            responseContent.textContent = `// ${message}`;
        }
        
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        setTimeout(() => {
            const emptyState = document.querySelector('.empty-state');
            if (emptyState && emptyState.textContent.includes('No search history yet')) {
                console.log('No data found. In a real application, the API would return data here.');
            }
        }, 1000);
    </script>
</body>
</html>