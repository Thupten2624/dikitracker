<?php
// index.php — Diki Word Tracker (versión con CKEditor 4 LTS con interlineado corregido)
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Diki Word Tracker</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* === Estilo Apple minimal === */
*{box-sizing:border-box;margin:0;padding:0;}
body{
  font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
  background:#f5f5f7;
  color:#1d1d1f;
  transition:background 0.3s,color 0.3s;
}
.dark-mode{
  background:#1d1d1f;
  color:#f5f5f7;
}
a{color:inherit;text-decoration:none;}
.dark-mode a{color:#fff;}
header{
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  background:#fff;
  box-shadow:0 1px 6px rgba(0,0,0,0.08);
  position:sticky;
  top:0;
  z-index:100;
  border-bottom:1px solid #eaeaea;
  padding:10px 0;
  transition:background 0.3s;
}
.dark-mode header{background:#2c2c2e;border-bottom:1px solid #3a3a3c;}
header h1{font-size:1.6rem;font-weight:700;margin-bottom:4px;}
header h2{font-size:1rem;color:#555;margin-bottom:10px;}
.dark-mode header h2{color:#ddd;}
nav{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  justify-content:center;
  align-items:center;
}
nav button, nav select{
  padding:7px 12px;
  border:none;
  border-radius:10px;
  background:#007aff;
  color:white;
  font-weight:500;
  cursor:pointer;
  font-size:1rem;
  transition:background 0.3s;
}
nav button:hover{background:#005bb5;}
.dark-mode nav button, .dark-mode nav select{background:#0a84ff;color:#fff;}
nav select{
  appearance:none;
  background:#007aff url("data:image/svg+xml;utf8,<svg fill='white' height='12' width='12' xmlns='http://www.w3.org/2000/svg'><polygon points='0,0 12,0 6,8'/></svg>") no-repeat right 10px center;
  background-size:10px;
  padding-right:25px;
}

/* ===== Contenido ===== */
.container{padding:20px;max-width:900px;margin:0 auto;}
form{display:flex;flex-direction:column;gap:10px;margin-bottom:20px;}
form input{
  padding:10px 14px;
  border:1px solid #ccc;
  border-radius:10px;
  font-size:1rem;
  width:100%;
}
form button{
  align-self:flex-start;
  background:#007aff;
  color:white;
  border:none;
  padding:10px 20px;
  border-radius:10px;
  cursor:pointer;
  font-weight:600;
  font-size:1rem;
}
.dark-mode form input{background:#2c2c2e;color:#fff;border:1px solid #555;}
.dark-mode form button{background:#0a84ff;}

/* ===== Tabla ===== */
table{
  width:100%;
  border-collapse:collapse;
  margin-top:20px;
  background:white;
  border-radius:12px;
  overflow:hidden;
}
.dark-mode table{background:#2c2c2e;}
th,td{text-align:left;padding:12px;border-bottom:1px solid #eee;font-size:1rem;}
th{background:#f0f0f0;font-weight:600;}
.dark-mode th{background:#3a3a3c;color:#fff;}
tr:hover{background:#fafafa;}
.dark-mode tr:hover{background:#343436;}
.revisada{background:rgba(46,204,113,0.25)!important;}
.pendiente{background:transparent!important;}
button.mark{
  padding:6px 10px;
  border-radius:8px;
  border:none;
  cursor:pointer;
  background:#007aff;
  color:white;
  font-size:1rem;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:4px;
}
button.mark:hover{background:#005bb5;}

/* ======= CONTROLES HISTORIAL ======= */
#historySection label{
  display:flex;
  align-items:center;
  margin-right:15px;
  font-size:1rem;
  font-weight:500;
}
#historySection select,
#historySection input[type="text"]{
  padding:12px 16px;
  font-size:17px;
  border:1px solid #ccc;
  border-radius:10px;
  margin-left:8px;
  color:#333;
  font-family:inherit;
}
.dark-mode #historySection select,
.dark-mode #historySection input[type="text"]{
  background:#2c2c2e;
  border:1px solid #555;
  color:#fff;
}
#historyControls{
  display:flex;
  flex-wrap:wrap;
  gap:15px;
  align-items:center;
  margin-bottom:15px;
}

/* ===== MODAL ALERTA CENTRADO ===== */
#alertModal{
  display:none;
  position:fixed;
  top:0;left:0;width:100%;height:100%;
  background:rgba(0,0,0,0.6);
  align-items:center;
  justify-content:center;
  z-index:9999;
}
#alertModal.active{display:flex;}
#alertBox{
  background:#fff;
  padding:20px;
  border-radius:12px;
  text-align:center;
  max-width:300px;
  box-shadow:0 4px 15px rgba(0,0,0,0.3);
}
.dark-mode #alertBox{background:#2c2c2e;color:#fff;}
#alertBox p{font-size:1rem;margin-bottom:15px;}
#alertBox button{
  padding:8px 16px;
  border:none;
  border-radius:8px;
  background:#007aff;
  color:white;
  font-weight:600;
  cursor:pointer;
}

/* ===== MODAL EDITOR (Word Board) ===== */
#boardModal{
  display:none;
  position:fixed;
  top:0;left:0;width:100%;height:100%;
  background:rgba(0,0,0,0.6);
  align-items:center;
  justify-content:center;
  z-index:9999;
}
#boardModal.active{display:flex;}
#boardModal .board-box{
  background:#fff;
  border-radius:12px;
  max-width:800px;
  width:90%;
  padding:20px;
  box-shadow:0 4px 20px rgba(0,0,0,0.4);
}
.dark-mode #boardModal .board-box{background:#2c2c2e;color:#fff;}
/* Estilos específicos para CKEditor - SOLO prevenir conflictos mínimos */
#editor{
  width:100%;
  min-height:300px;
  height:auto;
  box-sizing:border-box;
  display:none; /* Ocultamos el textarea original */
}

/* CONTENEDOR PRINCIPAL DE CKEditor - MANTENER ESTILOS ORIGINALES */
.cke_chrome {
  width: 100% !important;
  border: 1px solid #ccc !important;
  border-radius: 10px !important;
  overflow: hidden !important;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
}

/* TOOLBAR - RESTAURAR ESTILOS ORIGINALES */
.cke_top {
  background: #f8f8f8 !important;
  border-bottom: 1px solid #ccc !important;
  padding: 6px 8px 0 !important;
  white-space: normal !important;
}

.cke_toolgroup {
  background: #fff !important;
  border: 1px solid #ccc !important;
  border-radius: 5px !important;
  margin: 0 4px 4px 0 !important;
  padding: 2px !important;
  float: none !important;
  display: inline-block !important;
}

.cke_button {
  background: none !important;
  border: none !important;
  border-radius: 3px !important;
  padding: 4px 6px !important;
  margin: 0 !important;
  cursor: pointer !important;
}

.cke_button:hover {
  background: #e0e0e0 !important;
}

.cke_combo_button {
  background: #fff !important;
  border: 1px solid #ccc !important;
  border-radius: 5px !important;
  padding: 2px 4px !important;
  margin: 0 4px 4px 0 !important;
}

/* ÁREA DE EDICIÓN - INTERLINEADO CORREGIDO */
.cke_contents {
  border: 1px solid #ccc !important;
  border-top: none !important;
  border-radius: 0 0 10px 10px !important;
  min-height: 300px !important;
  background: white !important;
}

/* CORREGIR INTERLINEADO EN EL CONTENIDO EDITABLE - ESTO ES LO QUE FALTABA */
.cke_editable {
  line-height: 1.2 !important;
  font-size: 14px !important;
}

.cke_editable p {
  line-height: 1.2 !important;
  margin: 0 0 8px 0 !important;
}

.cke_editable div {
  line-height: 1.2 !important;
}

/* BOTÓN DE COLOR - ESPECÍFICO */
.cke_button__textcolor_icon,
.cke_button__bgcolor_icon {
  background-image: none !important;
  position: relative !important;
}

.cke_button__textcolor_icon:after {
  content: "A" !important;
  color: #333 !important;
  font-weight: bold !important;
  font-size: 14px !important;
  position: absolute !important;
  top: 50% !important;
  left: 50% !important;
  transform: translate(-50%, -50%) !important;
}

.cke_button__bgcolor_icon:after {
  content: "■" !important;
  color: #333 !important;
  font-size: 16px !important;
  position: absolute !important;
  top: 50% !important;
  left: 50% !important;
  transform: translate(-50%, -50%) !important;
}

/* BOTÓN DE MAYÚSCULAS PERSONALIZADO */
.cke_button__uppercase_icon {
  background-image: none !important;
  position: relative !important;
}

.cke_button__uppercase_icon:after {
  content: "AA" !important;
  color: #333 !important;
  font-weight: bold !important;
  font-size: 12px !important;
  position: absolute !important;
  top: 50% !important;
  left: 50% !important;
  transform: translate(-50%, -50%) !important;
}

/* BOTÓN DE MINÚSCULAS PERSONALIZADO */
.cke_button__lowercase_icon {
  background-image: none !important;
  position: relative !important;
}

.cke_button__lowercase_icon:after {
  content: "aa" !important;
  color: #333 !important;
  font-weight: bold !important;
  font-size: 12px !important;
  position: absolute !important;
  top: 50% !important;
  left: 50% !important;
  transform: translate(-50%, -50%) !important;
}

/* MODO OSCURO PARA CKEDITOR */
.dark-mode .cke_chrome {
  border-color: #555 !important;
  background: #2c2c2e !important;
}

.dark-mode .cke_top {
  background: #3a3a3c !important;
  border-bottom-color: #555 !important;
}

.dark-mode .cke_toolgroup {
  background: #2c2c2e !important;
  border-color: #555 !important;
}

.dark-mode .cke_button {
  color: #fff !important;
}

.dark-mode .cke_button:hover {
  background: #444 !important;
}

.dark-mode .cke_combo_button {
  background: #2c2c2e !important;
  border-color: #555 !important;
  color: #fff !important;
}

.dark-mode .cke_contents {
  background: #3a3a3c !important;
  border-color: #555 !important;
  color: #fff !important;
}

.dark-mode .cke_editable {
  background: #3a3a3c !important;
  color: #fff !important;
  line-height: 1.2 !important;
}

.dark-mode .cke_editable p {
  line-height: 1.2 !important;
}

.dark-mode .cke_button__textcolor_icon:after,
.dark-mode .cke_button__bgcolor_icon:after,
.dark-mode .cke_button__uppercase_icon:after,
.dark-mode .cke_button__lowercase_icon:after {
  color: #fff !important;
}

#boardModal button{
  margin-top:15px;
  padding:8px 16px;
  border:none;
  border-radius:8px;
  font-weight:600;
  cursor:pointer;
}
#saveNoteBtn{background:#007aff;color:#fff;}
#closeBoardBtn{background:#999;color:#fff;}

/* ===== Responsive ===== */
@media(max-width:600px){
  #historyControls{flex-direction:column;align-items:stretch;gap:10px;}
  #historySection label{width:100%;justify-content:space-between;}
  #historySection select,
  #historySection input[type="text"]{
    flex:1;
    font-size:17px;
    padding:16px 18px;
  }
  #searchInput:focus{
    transform:scale(1.02);
    transition:0.2s ease;
  }
  button.mark{font-size:0.9rem;padding:7px;}
  
  /* CKEditor responsive */
  .cke_toolbar {
    display: inline-block !important;
  }
}

/* === FIX FINAL CORRECTO === */
#historyTable th:first-child,
#historyTable td:first-child { width: 45%; text-align: left; word-break: break-word; }
#historyTable th:nth-child(2),
#historyTable td:nth-child(2) { width: 20%; text-align: center; }
#historyTable th:nth-child(3),
#historyTable td:nth-child(3) { width: 35%; text-align: right; }
#historyTable td:nth-child(3) { white-space: nowrap; }
#historyTable td:nth-child(3) button.mark {
  display: inline-block; margin-left: 5px; padding: 6px 10px;
  font-size: 0.9rem; border-radius: 8px; border: none;
  background: #007aff; color: white; cursor: pointer;
  transition: background 0.2s ease;
}
#historyTable td:nth-child(3) button.mark:hover { background: #005bb5; }
@media (max-width: 600px) {
  #historyTable td:nth-child(3) button.mark { margin-left: 3px; padding: 5px 7px; font-size: 0.8rem; }
}

/* ===== PAGINACIÓN ===== */
#paginationTop, #paginationBottom{
  display:flex; justify-content:flex-end; align-items:center; gap:5px; margin:10px 0; font-size:0.9rem;
}
#paginationTop button, #paginationBottom button{
  padding:5px 10px; border:none; border-radius:6px; background:#007aff; color:white; cursor:pointer; transition:background 0.2s;
}
#paginationTop button:hover, #paginationBottom button:hover{background:#005bb5;}
#paginationTop span, #paginationBottom span{margin:0 5px;}
</style>
</head>
<body>

<header>
  <h1 id="title">Diki Word Tracker</h1>
  <h2 id="subtitle">Polish-English Vocabulary Journal</h2>
  <nav>
    <select id="langSelect">
      <option value="en">English</option>
      <option value="pl">Polski</option>
    </select>
    <button id="newWordBtn" title="Add new word"><i class="fa-solid fa-plus"></i></button>
    <button id="historyBtn" title="History"><i class="fa-solid fa-clock-rotate-left"></i></button>
    <button id="toggleModeBtn" title="Toggle dark/light"><i class="fa-solid fa-moon"></i></button>
  </nav>
</header>

<div class="container">
  <div id="newWordSection">
    <form id="wordForm">
      <input type="text" id="wordInput" placeholder="Enter word" required>
      <button type="submit" id="addBtn"><i class="fa-solid fa-save"></i> Add</button>
    </form>
  </div>

  <div id="historySection" style="display:none;">
    <div id="historyControls">
      <label><span id="labelFilter">Filter:</span>
        <select id="filterSelect">
          <option value="all">All</option>
          <option value="pending">Pending</option>
          <option value="reviewed">Reviewed</option>
        </select>
      </label>
      <label><span id="labelOrder">Order:</span>
        <select id="orderSelect">
          <option value="ASC">A-Z</option>
          <option value="DESC">Z-A</option>
        </select>
      </label>
      <label><span id="labelSearch">Search word:</span>
        <input type="text" id="searchInput" placeholder="Search...">
      </label>
      <span id="totalWords" style="margin-left:auto;font-weight:600;"></span>
    </div>

    <div id="paginationTop"></div>
    <table id="historyTable">
      <thead>
        <tr>
          <th id="thWord">Word</th>
          <th id="thStatus">Status</th>
          <th id="thActions">Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
    <div id="paginationBottom"></div>
  </div>
</div>

<!-- Modal alerta centrado -->
<div id="alertModal">
  <div id="alertBox">
    <p id="alertMessage"></p>
    <button id="alertOk">OK</button>
  </div>
</div>

<!-- MODAL EDITOR -->
<div id="boardModal">
  <div class="board-box">
    <h2 id="boardTitle">Word Board</h2>
    <!-- CKEditor reemplazará este textarea -->
    <textarea id="editor" name="editor"></textarea>
    <div style="text-align:right;">
      <button id="saveNoteBtn"><i class="fa-solid fa-save"></i> Save</button>
      <button id="closeBoardBtn"><i class="fa-solid fa-xmark"></i> Close</button>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- CKEditor 4 FULL - CON TODOS LOS PLUGINS -->
<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
<script>
// --- Editor variables ---
let editorInstance = null;
let currentWordId = null;

// Plugin personalizado para convertir a mayúsculas
CKEDITOR.plugins.add('uppercase', {
    init: function(editor) {
        editor.addCommand('transformToUppercase', {
            exec: function(editor) {
                var selection = editor.getSelection();
                var selectedText = selection.getSelectedText();
                
                if (selectedText) {
                    // Convertir el texto seleccionado a mayúsculas
                    var uppercaseText = selectedText.toUpperCase();
                    
                    // Reemplazar el texto seleccionado con la versión en mayúsculas
                    var ranges = selection.getRanges();
                    for (var i = 0; i < ranges.length; i++) {
                        ranges[i].deleteContents();
                        ranges[i].insertNode(new CKEDITOR.dom.text(uppercaseText, editor.document));
                    }
                }
            }
        });
        
        editor.ui.addButton('Uppercase', {
            label: 'Convertir texto seleccionado a MAYÚSCULAS',
            command: 'transformToUppercase',
            toolbar: 'transform',
            icon: 'uppercase'
        });
    }
});

// Plugin personalizado para convertir a minúsculas
CKEDITOR.plugins.add('lowercase', {
    init: function(editor) {
        editor.addCommand('transformToLowercase', {
            exec: function(editor) {
                var selection = editor.getSelection();
                var selectedText = selection.getSelectedText();
                
                if (selectedText) {
                    // Convertir el texto seleccionado a minúsculas
                    var lowercaseText = selectedText.toLowerCase();
                    
                    // Reemplazar el texto seleccionado con la versión en minúsculas
                    var ranges = selection.getRanges();
                    for (var i = 0; i < ranges.length; i++) {
                        ranges[i].deleteContents();
                        ranges[i].insertNode(new CKEDITOR.dom.text(lowercaseText, editor.document));
                    }
                }
            }
        });
        
        editor.ui.addButton('Lowercase', {
            label: 'Convertir texto seleccionado a minúsculas',
            command: 'transformToLowercase',
            toolbar: 'transform',
            icon: 'lowercase'
        });
    }
});

/* OPEN WORD BOARD - VERSIÓN CON INTERLINEADO CORREGIDO Y TOOLBAR MEJORADO */
function openBoard(wordId, word){
  currentWordId = wordId;
  let lang = $('#langSelect').val();
  $('#boardTitle').text(lang==='pl'?`Tablica słowa: ${word}`:`Word Board: ${word}`);

  // Mostrar modal
  $('#boardModal').css('display','flex').hide().fadeIn(220, function(){
      
      // Destruir editor previo si existe
      if (editorInstance) {
          try { 
              editorInstance.destroy(true); 
          } catch(e){ 
              console.log('Editor ya destruido');
          }
          editorInstance = null;
      }

      // Limpiar textarea
      document.getElementById('editor').value = '';

      // Inicializar inmediatamente
      setTimeout(function(){
          // CONFIGURACIÓN CON TOOLBAR ORGANIZADA E INTERLINEADO CORREGIDO
          // AHORA INCLUYE HERRAMIENTAS ADICIONALES ÚTILES PARA VOCABULARIO
          editorInstance = CKEDITOR.replace('editor', {
              height: 300,
              // TOOLBAR MEJORADA CON HERRAMIENTAS ÚTILES PARA APRENDIZAJE DE IDIOMAS
              toolbar: [
                  { name: 'document', items: [ 'Source', '-', 'Preview', 'Print' ] },
                  { name: 'clipboard', items: [ 'Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo' ] },
                  { name: 'editing', items: [ 'Find', 'Replace', '-', 'SelectAll' ] },
                  '/',
                  { name: 'basicstyles', items: [ 'Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat' ] },
                  { name: 'paragraph', items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock' ] },
                  { name: 'links', items: [ 'Link', 'Unlink', 'Anchor' ] },
                  { name: 'insert', items: [ 'Image', 'Table', 'HorizontalRule', 'SpecialChar', 'Iframe' ] },
                  '/',
                  { name: 'styles', items: [ 'Styles', 'Format', 'Font', 'FontSize' ] },
                  // BOTONES DE COLOR EN SU PROPIA SECCIÓN
                  { name: 'colors', items: [ 'TextColor', 'BGColor' ] },
                  // NUEVA SECCIÓN PARA TRANSFORMACIÓN DE TEXTO
                  { name: 'transform', items: [ 'Uppercase', 'Lowercase' ] },
                  { name: 'tools', items: [ 'Maximize', 'ShowBlocks' ] }
              ],
              // Asegurar que los plugins necesarios estén disponibles
              extraPlugins: 'colorbutton,font,justify,div,iframe,showblocks,pastetext,pastefromword,uppercase,lowercase',
              // Configuración de colores
              colorButton_colors: '000,800000,8B4513,2F4F4F,008080,000080,4B0082,696969,' +
                                  'B22222,A52A2A,DAA520,006400,40E0D0,0000CD,800080,808080,' +
                                  'F00,FF8C00,FFD700,008000,0FF,00F,EE82EE,A9A9A9,' +
                                  'FFA07A,FFA500,FFFF00,00FF00,AFEEEE,ADD8E6,DDA0DD,D3D3D3,' +
                                  'FFF0F5,FAEBD7,FFFFE0,F0FFF0,F0FFFF,F0F8FF,E6E6FA,FFF',
              colorButton_enableMore: true,
              // CONFIGURACIÓN ESPECÍFICA PARA INTERLINEADO
              contentsCss: [
                  'https://cdn.ckeditor.com/4.22.1/full/contents.css',
                  // Sobrescribir el interlineado con CSS personalizado
                  'data:text/css,' + encodeURIComponent(
                      'body { line-height: 1.2 !important; font-size: 14px !important; } ' +
                      'p { line-height: 1.2 !important; margin: 0 0 8px 0 !important; } ' +
                      'div { line-height: 1.2 !important; } ' +
                      'td { line-height: 1.2 !important; } ' +
                      'li { line-height: 1.2 !important; }'
                  )
              ],
              // Forzar interlineado simple
              coreStyles_lineHeight: {
                  element: 'span',
                  styles: { 'line-height': '1.2' },
                  overrides: [ { element: 'line-height' } ]
              },
              // Mejorar la apariencia
              removeButtons: '',
              autoParagraph: true,
              enterMode: CKEDITOR.ENTER_P,
              // Configuración adicional útil
              font_names: 'Arial/Arial, Helvetica, sans-serif;' +
                         'Times New Roman/Times New Roman, Times, serif;' +
                         'Courier New/Courier New, Courier, monospace;' +
                         'Georgia/Georgia, serif;' +
                         'Verdana/Verdana, Geneva, sans-serif;' +
                         'Impact/Impact, Charcoal, sans-serif',
              // Skin por defecto para mejor apariencia
              skin: 'moono-lisa'
          });

          // Evento para asegurar interlineado correcto
          editorInstance.on('instanceReady', function() {
              // Forzar interlineado después de cargar datos
              setTimeout(function() {
                  if (editorInstance) {
                      var data = editorInstance.getData();
                      // Reemplazar cualquier estilo de line-height existente
                      data = data.replace(/line-height:\s*[^;"]*;?/gi, '');
                      editorInstance.setData(data);
                  }
              }, 100);
          });

          // Cargar datos después de inicializar
          $.getJSON('get_note.php', {word_id: wordId}, function(data){
              if (editorInstance) {
                  editorInstance.setData(data.content || '');
              }
          }).fail(function(){
              console.log('Error cargando nota');
          });

      }, 50);
  });
}

/* CLOSE BOARD */
$('#closeBoardBtn').click(function(){
  if(editorInstance){
      try { 
          editorInstance.destroy(true); 
      } catch(e){ 
          console.log('Error destruyendo editor:', e);
      }
      editorInstance = null;
  }
  $('#boardModal').fadeOut(200);
});

/* SAVE NOTE */
$('#saveNoteBtn').click(function(){
  if(!currentWordId) return;
  
  let content = '';
  if(editorInstance && typeof editorInstance.getData === 'function'){
      content = editorInstance.getData();
  } else {
      const ta = document.getElementById('editor');
      content = ta ? ta.value : '';
  }
  
  $.post('save_note.php', {word_id: currentWordId, content: content}, function(resp){
      let res;
      try{ 
          res = JSON.parse(resp); 
      } catch(e){ 
          console.error('Error parsing response:', resp); 
          return; 
      }
      if(res.success){
          let lang = $('#langSelect').val();
          showAlert(lang==='pl'?'Zapisano notatkę!':'Note saved!');
          if(editorInstance){
              try{ editorInstance.destroy(true); } catch(e){ }
              editorInstance = null;
          }
          $('#boardModal').fadeOut(200);
      } else {
          showAlert(res.message || 'Error saving');
      }
  });
});

/* === ALERTA === */
function showAlert(message){ 
    $('#alertMessage').text(message); 
    $('#alertModal').addClass('active'); 
}
$('#alertOk').click(function(){
    $('#alertModal').removeClass('active');
});

/* === NAV y Modo oscuro === */
$('#newWordBtn').click(function(){ 
    $('#newWordSection').show(); 
    $('#historySection').hide(); 
});
$('#historyBtn').click(function(){ 
    $('#newWordSection').hide(); 
    $('#historySection').show(); 
    loadHistory(); 
});
$('#toggleModeBtn').click(function(){
    $('body').toggleClass('dark-mode');
    $('#toggleModeBtn').html($('body').hasClass('dark-mode')?'<i class="fa-solid fa-sun"></i>':'<i class="fa-solid fa-moon"></i>');
});

/* === Añadir palabra === */
$('#wordForm').submit(function(e){
    e.preventDefault();
    let word = $('#wordInput').val().trim();
    if(!word) return;
    $.post('add_word.php', {word: word}, function(data){
        let res;
        try{
            res = JSON.parse(data);
        } catch(e){
            console.error(data);
            return;
        }
        let lang = $('#langSelect').val();
        if(res.success){ 
            $('#wordInput').val(''); 
            showAlert(lang==='pl'?'Dodano pomyślnie!':'Added successfully!'); 
            if($('#historySection').is(':visible')) loadHistory(); 
        } else { 
            showAlert(res.message); 
        }
    });
});

/* === PAGINACIÓN, HISTORIAL y FILTROS === */
let currentPage = 1;
const pageSize = 20;
let currentData = [];

function renderTablePage(){
    const start = (currentPage - 1) * pageSize;
    const end = start + pageSize;
    const pageData = currentData.slice(start, end);
    let lang = $('#langSelect').val();
    let tbody = '';
    const iconBoard = '<i class="fa-solid fa-chalkboard"></i>';
    pageData.forEach(item => {
        const iconToggle = item.status === 'reviewed'
            ? '<i class="fa-solid fa-rotate-left"></i>'
            : '<i class="fa-solid fa-check"></i>';
        const iconDelete = '<i class="fa-solid fa-trash"></i>';
        tbody += `
            <tr class="${item.status === 'reviewed' ? 'revisada' : 'pendiente'}">
                <td><a href="${item.url}" target="_blank">${item.word}</a></td>
                <td>${item.status === 'reviewed' ? (lang === 'pl' ? 'Sprawdzone' : 'Reviewed') : (lang === 'pl' ? 'Do sprawdzenia' : 'Pending')}</td>
                <td>
                    <button class="mark" onclick="toggleStatus(${item.id},'${item.status}')">${iconToggle}</button>
                    <button class="mark" onclick="deleteWord(${item.id})">${iconDelete}</button>
                    <button class="mark" onclick="openBoard(${item.id}, '${item.word.replace(/'/g, "\\'")}')">${iconBoard}</button>
                </td>
            </tr>`;
    });
    $('#historyTable tbody').html(tbody);
    renderPagination();
}

function renderPagination(){
    const totalPages = Math.ceil(currentData.length / pageSize) || 1;
    const lang = $('#langSelect').val();
    const pageText = (lang === 'pl' ? `Strona ${currentPage} z ${totalPages}` : `Page ${currentPage} of ${totalPages}`);
    const paginationHtml = `<button onclick="gotoPage(1)">${lang === 'pl' ? 'Pierwsza' : 'First'}</button>
                            <button onclick="gotoPage(currentPage - 1)">${lang === 'pl' ? 'Poprzednia' : 'Prev'}</button>
                            <span>${pageText}</span>
                            <button onclick="gotoPage(currentPage + 1)">${lang === 'pl' ? 'Następna' : 'Next'}</button>
                            <button onclick="gotoPage(${totalPages})">${lang === 'pl' ? 'Ostatnia' : 'Last'}</button>`;
    $('#paginationTop, #paginationBottom').html(paginationHtml);
}

function gotoPage(page){
    const totalPages = Math.ceil(currentData.length / pageSize) || 1;
    if(page < 1) page = 1;
    if(page > totalPages) page = totalPages;
    currentPage = page;
    renderTablePage();
}

function loadHistory(){
    $.getJSON('get_words.php', {
        status: $('#filterSelect').val(),
        search: $('#searchInput').val(),
        order: $('#orderSelect').val()
    }, function(data){
        currentData = data;
        currentPage = 1;
        let lang = $('#langSelect').val();
        let totalText = (lang === 'pl' ? `${currentData.length} słów` : `${currentData.length} words`);
        $('#totalWords').text(totalText);
        renderTablePage();
    });
}

$('#filterSelect, #orderSelect').on('change', loadHistory);
$('#searchInput').on('input', loadHistory);

function toggleStatus(id, current){
    let newStatus = current === 'pending' ? 'reviewed' : 'pending';
    $.post('update_word.php', {id: id, status: newStatus}, loadHistory);
}

function deleteWord(id){
    let lang = $('#langSelect').val();
    if(confirm(lang === 'pl' ? 'Na pewno chcesz usunąć?' : 'Are you sure?')){
        $.post('delete_word.php', {id: id}, loadHistory);
    }
}

$('#langSelect').change(function(){
    let lang = $(this).val();
    if(lang === 'pl'){
        $('#title').text('Śledzenie słów Diki');
        $('#subtitle').text('Dziennik słownictwa polsko-angielskiego');
        $('#wordInput').attr('placeholder','Wpisz słowo');
        $('#addBtn').html('<i class="fa-solid fa-save"></i> Dodaj');
        $('#labelFilter').text('Filtr:');
        $('#labelOrder').text('Sortuj:');
        $('#labelSearch').text('Szukaj słowa:');
        $('#filterSelect option[value="all"]').text('Wszystkie');
        $('#filterSelect option[value="pending"]').text('Do sprawdzenia');
        $('#filterSelect option[value="reviewed"]').text('Sprawdzone');
        $('#orderSelect option[value="ASC"]').text('A-Z');
        $('#orderSelect option[value="DESC"]').text('Z-A');
        $('#thWord').text('Słowo');
        $('#thStatus').text('Status');
        $('#thActions').text('Akcje');
    } else {
        $('#title').text('Diki Word Tracker');
        $('#subtitle').text('Polish-English Vocabulary Journal');
        $('#wordInput').attr('placeholder','Enter word');
        $('#addBtn').html('<i class="fa-solid fa-save"></i> Add');
        $('#labelFilter').text('Filter:');
        $('#labelOrder').text('Order:');
        $('#labelSearch').text('Search word:');
        $('#filterSelect option[value="all"]').text('All');
        $('#filterSelect option[value="pending"]').text('Pending');
        $('#filterSelect option[value="reviewed"]').text('Reviewed');
        $('#orderSelect option[value="ASC"]').text('A-Z');
        $('#orderSelect option[value="DESC"]').text('Z-A');
        $('#thWord').text('Word');
        $('#thStatus').text('Status');
        $('#thActions').text('Actions');
    }
    loadHistory();
});
</script>
</body>
</html>