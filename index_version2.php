<?php
// index.php — Diki Word Tracker
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diki Word Tracker - Polish-English Vocabulary Journal</title>
    <meta name="description" content="Track and manage your Polish-English vocabulary with advanced editing capabilities">
    
    <!-- Styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📚</text></svg>">
</head>
<body>
    <!-- Pantalla de Bienvenida Simplificada -->
    <section class="welcome-screen">
        <div class="welcome-box">
            <h1 class="welcome-title">Welcome back,</h1>
            <h2 class="welcome-subtitle">my beloved Paula!</h2>
            <p class="welcome-text">Let's keep learning English</p>
            <p class="welcome-text">with Diki Word Tracker!</p>
            <button id="startAppBtn" class="welcome-button">Let's start</button>
        </div>
    </section>

    <!-- Contenido Principal de la Aplicación -->
    <div class="app-content">
        <header role="banner">
            <h1 id="title">Diki Word Tracker</h1>
            <h2 id="subtitle">Polish-English Vocabulary Journal</h2>
            <nav aria-label="Main navigation">
                <select id="langSelect" aria-label="Select language">
                    <option value="en">English</option>
                    <option value="pl">Polski</option>
                </select>
                <button id="newWordBtn" class="nav-button" title="Add new word" aria-label="Add new word">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                </button>
                <button id="historyBtn" class="nav-button" title="History" aria-label="View history">
                    <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                </button>
                <button id="toggleModeBtn" class="nav-button" title="Toggle dark/light mode" aria-label="Toggle dark mode">
                    <i class="fa-solid fa-moon" aria-hidden="true"></i>
                </button>
            </nav>
        </header>

        <main class="container" role="main">
            <section id="newWordSection" aria-labelledby="newWordTitle">
                <h2 id="newWordTitle" class="sr-only">Add New Word</h2>
                <form id="wordForm" class="form-group" aria-label="Add new word form">
                    <input type="text" id="wordInput" class="form-input" placeholder="Enter word" required
                           aria-required="true" aria-label="Word to add">
                    <button type="submit" id="addBtn" class="btn" aria-label="Save word">
                        <i class="fa-solid fa-save" aria-hidden="true"></i> Add
                    </button>
                </form>
            </section>

            <section id="historySection" style="display:none;" aria-labelledby="historyTitle">
                <h2 id="historyTitle" class="sr-only">Word History</h2>
                
                <div class="history-controls" role="toolbar" aria-label="History controls">
                    <div class="control-group">
                        <span id="labelFilter" class="control-label">Filter:</span>
                        <select id="filterSelect" class="control-input" aria-labelledby="labelFilter">
                            <option value="all">All</option>
                            <option value="pending">Pending</option>
                            <option value="reviewed">Reviewed</option>
                        </select>
                    </div>
                    
                    <div class="control-group">
                        <span id="labelOrder" class="control-label">Order:</span>
                        <select id="orderSelect" class="control-input" aria-labelledby="labelOrder">
                            <option value="ASC">A-Z</option>
                            <option value="DESC">Z-A</option>
                        </select>
                    </div>
                    
                    <div class="control-group">
                        <span id="labelSearch" class="control-label">Search word:</span>
                        <input type="text" id="searchInput" class="control-input" placeholder="Search..." 
                               aria-labelledby="labelSearch">
                    </div>
                    
                    <span id="totalWords" class="control-label" aria-live="polite"></span>
                </div>

                <div id="paginationTop" class="pagination" role="navigation" aria-label="Pagination top"></div>
                
                <div class="table-container" role="region" aria-labelledby="historyTitle">
                    <table id="historyTable" class="data-table" aria-label="Word history table">
                        <thead>
                            <tr>
                                <th id="thWord" scope="col">Word</th>
                                <th id="thStatus" scope="col">Status</th>
                                <th id="thActions" scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody aria-live="polite" aria-relevant="additions removals">
                            <!-- Dynamic content will be inserted here -->
                        </tbody>
                    </table>
                </div>
                
                <div id="paginationBottom" class="pagination" role="navigation" aria-label="Pagination bottom"></div>
            </section>
        </main>

        <!-- Alert Modal -->
        <div id="alertModal" class="modal" role="alertdialog" aria-labelledby="alertMessage" aria-modal="true">
            <div class="modal-content">
                <p id="alertMessage" role="alert"></p>
                <button id="alertOk" class="btn" aria-label="Close alert">OK</button>
            </div>
        </div>

        <!-- Word Board Modal -->
        <div id="boardModal" class="modal" role="dialog" aria-labelledby="boardTitle" aria-modal="true">
            <div class="board-box modal-content">
                <h2 id="boardTitle">Word Board</h2>
                <div role="application" aria-label="Text editor">
                    <textarea id="editor" name="editor" style="display:none;" aria-label="Text editor content"></textarea>
                </div>
                <div style="text-align:right; margin-top: 20px;">
                    <button id="saveNoteBtn" class="btn" aria-label="Save note">
                        <i class="fa-solid fa-save" aria-hidden="true"></i> Save
                    </button>
                    <button id="closeBoardBtn" class="btn" style="background:#999;" aria-label="Close editor">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
    <script src="js/scripts.js"></script>
</body>
</html>