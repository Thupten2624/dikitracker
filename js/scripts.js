// --- Estado de la aplicación ---
const AppState = {
    editorInstance: null,
    currentWordId: null,
    currentPage: 1,
    currentData: [],
    isLoading: false
};

// --- Inicialización ---
$(document).ready(function() {
    initializeApp();
});

function initializeApp() {
    // Verificar si es la primera vez
    if (!localStorage.getItem('appInitialized')) {
        showWelcomeScreen();
    } else {
        showMainApp();
    }
    
    // Cargar historial
    loadHistory();
    
    // Configurar eventos
    setupEventListeners();
    
    // Aplicar tema guardado
    applySavedTheme();
}

function showWelcomeScreen() {
    $('.welcome-screen').show();
    $('.app-content').hide();
    
    $('#startAppBtn').click(function() {
        $('.welcome-screen').hide();
        $('.app-content').show();
        localStorage.setItem('appInitialized', 'true');
        
        // Mostrar SweetAlert de bienvenida
        Swal.fire({
            title: '¡Bienvenida Paula!',
            text: 'Let\'s continue learning English together! 💖',
            icon: 'success',
            confirmButtonText: 'Let\'s go!',
            confirmButtonColor: '#007aff',
            background: getComputedStyle(document.body).backgroundColor,
            color: getComputedStyle(document.body).color,
            customClass: {
                popup: 'sweet-alert-custom'
            }
        });
    });
}

function showMainApp() {
    $('.welcome-screen').hide();
    $('.app-content').show();
}

function setupEventListeners() {
    // Navegación
    $('#newWordBtn').click(() => showSection('newWordSection'));
    $('#historyBtn').click(() => showSection('historySection'));
    $('#toggleModeBtn').click(toggleTheme);

    // Formularios
    $('#wordForm').on('submit', handleWordSubmit);
    
    // Modales (solo mantenemos el del editor)
    $('#closeBoardBtn').click(closeBoard);
    $('#saveNoteBtn').click(saveNote);

    // Filtros y búsqueda
    $('#filterSelect, #orderSelect').on('change', () => loadHistory());
    $('#searchInput').on('input', debounce(() => loadHistory(), 300));

    // Delegación de eventos para la tabla
    $('#historyTable').on('click', '.toggle-status', function() {
        const id = $(this).data('id');
        const status = $(this).data('status');
        toggleStatus(id, status);
    });

    $('#historyTable').on('click', '.delete-word', function() {
        deleteWord($(this).data('id'));
    });

    $('#historyTable').on('click', '.open-board', function() {
        openBoard($(this).data('id'), $(this).data('word'));
    });

    // Cambio de idioma
    $('#langSelect').change(function() {
        updateLanguage($(this).val());
    });
}

// --- Utilidades ---
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function escapeHtml(unsafe) {
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function setLoading(state) {
    AppState.isLoading = state;
    document.body.classList.toggle('loading', state);
}

// --- Gestión del Editor ---
function initEditor() {
    if (AppState.editorInstance) {
        try {
            AppState.editorInstance.destroy(true);
        } catch(e) {
            console.warn('Editor ya destruido:', e);
        }
        AppState.editorInstance = null;
    }

    // Limpiar textarea
    document.getElementById('editor').value = '';

    // Inicializar CKEditor después de un pequeño delay
    setTimeout(() => {
        AppState.editorInstance = CKEDITOR.replace('editor', {
            height: 300,
            toolbar: [
                { name: 'document', items: ['Source', '-', 'Preview', 'Print'] },
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll'] },
                '/',
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'] },
                { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                { name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'SpecialChar', 'Iframe'] },
                '/',
                { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor', 'UpperCase', 'LowerCase'] }, // AÑADIDOS BOTONES UPPERCASE Y LOWERCASE
                { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
            ],
            extraPlugins: 'colorbutton,font,justify,div,iframe,showblocks,pastetext,pastefromword',
            removePlugins: 'elementspath',
            resize_enabled: false
        });

        // Añadir comandos personalizados para Uppercase y Lowercase
        if (AppState.editorInstance) {
            AppState.editorInstance.addCommand('uppercase', {
                exec: function(editor) {
                    var selection = editor.getSelection();
                    var selectedText = selection.getSelectedText();
                    
                    if (selectedText) {
                        editor.insertText(selectedText.toUpperCase());
                    }
                }
            });

            AppState.editorInstance.addCommand('lowercase', {
                exec: function(editor) {
                    var selection = editor.getSelection();
                    var selectedText = selection.getSelectedText();
                    
                    if (selectedText) {
                        editor.insertText(selectedText.toLowerCase());
                    }
                }
            });

            // Añadir botones a la UI
            AppState.editorInstance.ui.addButton('UpperCase', {
                label: 'Convert to Uppercase',
                command: 'uppercase',
                toolbar: 'colors,2'
            });

            AppState.editorInstance.ui.addButton('LowerCase', {
                label: 'Convert to Lowercase',
                command: 'lowercase',
                toolbar: 'colors,3'
            });
        }
    }, 100);
}

function destroyEditor() {
    if (AppState.editorInstance) {
        try {
            AppState.editorInstance.destroy(true);
        } catch(e) {
            console.warn('Error destruyendo editor:', e);
        }
        AppState.editorInstance = null;
    }
}

function getEditorContent() {
    if (AppState.editorInstance && typeof AppState.editorInstance.getData === 'function') {
        return AppState.editorInstance.getData();
    }
    const textarea = document.getElementById('editor');
    return textarea ? textarea.value : '';
}

// --- Gestión de Modales con SweetAlert2 ---
function showAlert(message, type = 'success') {
    const lang = $('#langSelect').val();
    
    Swal.fire({
        text: message,
        icon: type,
        confirmButtonText: 'OK',
        confirmButtonColor: type === 'error' ? '#dc3545' : '#007aff',
        background: getComputedStyle(document.body).backgroundColor,
        color: getComputedStyle(document.body).color,
        customClass: {
            popup: 'sweet-alert-custom'
        },
        timer: type === 'success' ? 2000 : undefined,
        timerProgressBar: type === 'success'
    });
}

function openBoard(wordId, word) {
    AppState.currentWordId = wordId;
    const lang = $('#langSelect').val();
    $('#boardTitle').text(lang === 'pl' ? `Tablica słowa: ${word}` : `Word Board: ${word}`);

    // Mostrar modal
    $('#boardModal').css('display', 'flex').hide().fadeIn(220);
    
    // Inicializar editor
    initEditor();
    
    // Cargar contenido después de que el editor esté listo
    if (AppState.editorInstance) {
        AppState.editorInstance.on('instanceReady', function() {
            loadNoteContent(wordId);
        });
    } else {
        // Fallback si CKEditor no se carga
        setTimeout(() => loadNoteContent(wordId), 500);
    }
}

function loadNoteContent(wordId) {
    $.getJSON('get_note.php', { word_id: wordId })
        .done(data => {
            if (AppState.editorInstance) {
                AppState.editorInstance.setData(data.content || '');
            } else {
                // Fallback para textarea
                document.getElementById('editor').value = data.content || '';
            }
        })
        .fail(() => console.warn('Error cargando nota'));
}

function closeBoard() {
    destroyEditor();
    $('#boardModal').fadeOut(200);
}

// --- Gestión de Datos ---
async function loadHistory() {
    if (AppState.isLoading) return;
    
    setLoading(true);
    
    try {
        const data = await $.getJSON('get_words.php', {
            status: $('#filterSelect').val(),
            search: $('#searchInput').val(),
            order: $('#orderSelect').val()
        });
        
        AppState.currentData = data;
        AppState.currentPage = 1;
        updateUI();
    } catch (error) {
        console.error('Error loading history:', error);
        showAlert('Error loading data', 'error');
    } finally {
        setLoading(false);
    }
}

function updateUI() {
    renderTable();
    renderPagination();
    updateWordCount();
}

function renderTable() {
    const start = (AppState.currentPage - 1) * 20;
    const end = start + 20;
    const pageData = AppState.currentData.slice(start, end);
    const lang = $('#langSelect').val();
    
    const tbody = pageData.map(item => createTableRow(item, lang)).join('');
    $('#historyTable tbody').html(tbody);
}

function createTableRow(item, lang) {
    const statusClass = item.status === 'reviewed' ? 'status-reviewed' : 'status-pending';
    const statusText = item.status === 'reviewed' 
        ? (lang === 'pl' ? 'Sprawdzone' : 'Reviewed')
        : (lang === 'pl' ? 'Do sprawdzenia' : 'Pending');
    
    const icons = {
        toggle: item.status === 'reviewed' ? 'fa-rotate-left' : 'fa-check',
        delete: 'fa-trash',
        board: 'fa-chalkboard'
    };

    return `
        <tr class="${statusClass}">
            <td><a href="${escapeHtml(item.url)}" target="_blank" rel="noopener">${escapeHtml(item.word)}</a></td>
            <td>${statusText}</td>
            <td>
                <button class="action-btn toggle-status" data-id="${item.id}" data-status="${item.status}">
                    <i class="fa-solid ${icons.toggle}"></i>
                </button>
                <button class="action-btn delete-word" data-id="${item.id}">
                    <i class="fa-solid ${icons.delete}"></i>
                </button>
                <button class="action-btn open-board" data-id="${item.id}" data-word="${escapeHtml(item.word)}">
                    <i class="fa-solid ${icons.board}"></i>
                </button>
            </td>
        </tr>
    `;
}

function renderPagination() {
    const totalPages = Math.ceil(AppState.currentData.length / 20) || 1;
    const lang = $('#langSelect').val();
    
    const paginationHtml = `
        <button onclick="gotoPage(1)" ${AppState.currentPage === 1 ? 'disabled' : ''}>
            ${lang === 'pl' ? 'Pierwsza' : 'First'}
        </button>
        <button onclick="gotoPage(${AppState.currentPage - 1})" ${AppState.currentPage === 1 ? 'disabled' : ''}>
            ${lang === 'pl' ? 'Poprzednia' : 'Prev'}
        </button>
        <span>${lang === 'pl' ? `Strona ${AppState.currentPage} z ${totalPages}` : `Page ${AppState.currentPage} of ${totalPages}`}</span>
        <button onclick="gotoPage(${AppState.currentPage + 1})" ${AppState.currentPage === totalPages ? 'disabled' : ''}>
            ${lang === 'pl' ? 'Następna' : 'Next'}
        </button>
        <button onclick="gotoPage(${totalPages})" ${AppState.currentPage === totalPages ? 'disabled' : ''}>
            ${lang === 'pl' ? 'Ostatnia' : 'Last'}
        </button>
    `;
    
    $('#paginationTop, #paginationBottom').html(paginationHtml);
}

function gotoPage(page) {
    const totalPages = Math.ceil(AppState.currentData.length / 20) || 1;
    
    if (page < 1) page = 1;
    if (page > totalPages) page = totalPages;
    
    AppState.currentPage = page;
    renderTable();
    renderPagination();
    
    // Scroll suave a la parte superior de la tabla
    $('html, body').animate({
        scrollTop: $('#historyTable').offset().top - 100
    }, 300);
}

function updateWordCount() {
    const lang = $('#langSelect').val();
    const totalText = lang === 'pl' 
        ? `${AppState.currentData.length} słów`
        : `${AppState.currentData.length} words`;
    $('#totalWords').text(totalText);
}

// --- Gestión de Palabras ---
async function addWord(word) {
    if (!word.trim()) return;

    try {
        const response = await $.post('add_word.php', { word: word.trim() });
        const result = typeof response === 'string' ? JSON.parse(response) : response;
        const lang = $('#langSelect').val();

        if (result.success) {
            $('#wordInput').val('');
            
            // MOSTRAR MENSAJE DE ÉXITO Y REDIRIGIR A DIKI
            showAlert(lang === 'pl' ? 'Dodano pomyślnie! Przekierowanie do Diki...' : 'Added successfully! Redirecting to Diki...');
            
            // Redirigir a la URL de Diki después de un breve delay
            setTimeout(() => {
                window.open(result.url, '_blank');
            }, 1500);
            
            // Recargar el historial si está visible
            if ($('#historySection').is(':visible')) {
                await loadHistory();
            }
        } else {
            showAlert(result.message, 'error');
        }
    } catch (error) {
        console.error('Error adding word:', error);
        showAlert('Error adding word', 'error');
    }
}

async function toggleStatus(id, currentStatus) {
    const newStatus = currentStatus === 'pending' ? 'reviewed' : 'pending';
    
    try {
        await $.post('update_word.php', { id: id, status: newStatus });
        await loadHistory();
    } catch (error) {
        console.error('Error updating word status:', error);
        showAlert('Error updating status', 'error');
    }
}

async function deleteWord(id) {
    const lang = $('#langSelect').val();
    const message = lang === 'pl' ? 'Na pewno chcesz usunąć?' : 'Are you sure?';
    const confirmText = lang === 'pl' ? 'Tak, usuń!' : 'Yes, delete!';
    const cancelText = lang === 'pl' ? 'Anuluj' : 'Cancel';
    
    const result = await Swal.fire({
        title: lang === 'pl' ? 'Czy na pewno?' : 'Are you sure?',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: confirmText,
        cancelButtonText: cancelText,
        background: getComputedStyle(document.body).backgroundColor,
        color: getComputedStyle(document.body).color,
        customClass: {
            popup: 'sweet-alert-custom'
        }
    });

    if (result.isConfirmed) {
        try {
            await $.post('delete_word.php', { id: id });
            await loadHistory();
            showAlert(lang === 'pl' ? 'Usunięto pomyślnie!' : 'Deleted successfully!');
        } catch (error) {
            console.error('Error deleting word:', error);
            showAlert('Error deleting word', 'error');
        }
    }
}

async function saveNote() {
    if (!AppState.currentWordId) return;

    const content = getEditorContent();
    
    try {
        const response = await $.post('save_note.php', {
            word_id: AppState.currentWordId,
            content: content
        });
        
        const result = typeof response === 'string' ? JSON.parse(response) : response;
        const lang = $('#langSelect').val();

        if (result.success) {
            closeBoard();
            showAlert(lang === 'pl' ? 'Zapisano notatkę!' : 'Note saved!');
        } else {
            showAlert(result.message || 'Error saving', 'error');
        }
    } catch (error) {
        console.error('Error saving note:', error);
        showAlert('Error saving note', 'error');
    }
}

// --- Gestión de Idioma ---
function updateLanguage(lang) {
    const translations = {
        pl: {
            title: 'Śledzenie słów Diki',
            subtitle: 'Dziennik słownictwa polsko-angielskiego',
            wordInputPlaceholder: 'Wpisz słowo',
            addButton: '<i class="fa-solid fa-save"></i> Dodaj',
            labelFilter: 'Filtr:',
            labelOrder: 'Sortuj:',
            labelSearch: 'Szukaj słowa:',
            filterAll: 'Wszystkie',
            filterPending: 'Do sprawdzenia',
            filterReviewed: 'Sprawdzone',
            orderAsc: 'A-Z',
            orderDesc: 'Z-A',
            thWord: 'Słowo',
            thStatus: 'Status',
            thActions: 'Akcje'
        },
        en: {
            title: 'Diki Word Tracker',
            subtitle: 'Polish-English Vocabulary Journal',
            wordInputPlaceholder: 'Enter word',
            addButton: '<i class="fa-solid fa-save"></i> Add',
            labelFilter: 'Filter:',
            labelOrder: 'Order:',
            labelSearch: 'Search word:',
            filterAll: 'All',
            filterPending: 'Pending',
            filterReviewed: 'Reviewed',
            orderAsc: 'A-Z',
            orderDesc: 'Z-A',
            thWord: 'Word',
            thStatus: 'Status',
            thActions: 'Actions'
        }
    };

    const t = translations[lang];
    
    $('#title').text(t.title);
    $('#subtitle').text(t.subtitle);
    $('#wordInput').attr('placeholder', t.wordInputPlaceholder);
    $('#addBtn').html(t.addButton);
    $('#labelFilter').text(t.labelFilter);
    $('#labelOrder').text(t.labelOrder);
    $('#labelSearch').text(t.labelSearch);
    
    $('#filterSelect option[value="all"]').text(t.filterAll);
    $('#filterSelect option[value="pending"]').text(t.filterPending);
    $('#filterSelect option[value="reviewed"]').text(t.filterReviewed);
    $('#orderSelect option[value="ASC"]').text(t.orderAsc);
    $('#orderSelect option[value="DESC"]').text(t.orderDesc);
    
    $('#thWord').text(t.thWord);
    $('#thStatus').text(t.thStatus);
    $('#thActions').text(t.thActions);
    
    loadHistory();
}

// --- Navegación ---
function showSection(sectionName) {
    $('#newWordSection, #historySection').hide();
    $(`#${sectionName}`).show();
    
    if (sectionName === 'historySection') {
        loadHistory();
    }
}

function handleWordSubmit(e) {
    e.preventDefault();
    const word = $('#wordInput').val().trim();
    addWord(word);
}

// --- Tema ---
function toggleTheme() {
    $('body').toggleClass('dark-mode');
    const isDark = $('body').hasClass('dark-mode');
    $('#toggleModeBtn').html(isDark ? '<i class="fa-solid fa-sun"></i>' : '<i class="fa-solid fa-moon"></i>');
    localStorage.setItem('darkMode', isDark);
}

function applySavedTheme() {
    const savedTheme = localStorage.getItem('darkMode');
    if (savedTheme === 'true') {
        $('body').addClass('dark-mode');
        $('#toggleModeBtn').html('<i class="fa-solid fa-sun"></i>');
    }
}