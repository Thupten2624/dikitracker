<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Diki Word Tracker</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{
  font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
  background:#f5f5f7;
  color:#1d1d1f;
  transition:background 0.3s,color 0.3s;
}
header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:12px 20px;
  background:#fff;
  box-shadow:0 1px 6px rgba(0,0,0,0.08);
  position:sticky;
  top:0;
  z-index:100;
  border-bottom:1px solid #eaeaea;
}
header h1{
  font-size:1.4rem;
  font-weight:600;
  color:#111;
}
nav{display:flex;gap:10px;flex-wrap:wrap;}
nav button, nav select{
  padding:6px 12px;
  border:none;
  border-radius:10px;
  background:#007aff;
  color:white;
  font-weight:500;
  cursor:pointer;
  font-size:1rem;
  transition:background 0.3s,transform 0.1s;
}
nav button:hover{background:#005bb5;transform:scale(1.03);}
.container{padding:20px;max-width:900px;margin:0 auto;}
form{display:flex;flex-direction:column;gap:10px;margin-bottom:20px;}
form input{
  padding:10px 14px;
  border:1px solid #ccc;
  border-radius:10px;
  font-size:1rem;
  transition:border 0.3s,background 0.3s;
}
form input:focus{border-color:#007aff;outline:none;}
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
form button:hover{background:#005bb5;}
table{
  width:100%;
  border-collapse:collapse;
  margin-top:20px;
  background:white;
  border-radius:12px;
  overflow:hidden;
}
th,td{text-align:left;padding:12px;border-bottom:1px solid #eee;font-size:1rem;}
th{background:#f0f0f0;font-weight:600;}
.revisada{background:#d4edda;}
.pendiente{background:#fff3cd;}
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
button.mark i{font-size:1rem;}
button.mark:hover{background:#005bb5;}

/* ======= CONTROLES DE HISTORIAL ======= */
#historySection label{
  display:flex;
  align-items:center;
  margin-right:15px;
  font-size:1rem;
  font-weight:500;
}
#historySection select,
#historySection input[type="text"]{
  padding:10px 14px;
  font-size:1rem;
  border:1px solid #ccc;
  border-radius:10px;
  margin-left:8px;
  color:#333;
  font-family:inherit;
}
#historySection input[type="text"]:focus{border-color:#007aff;outline:none;}
#historyControls{
  display:flex;
  flex-wrap:wrap;
  gap:15px;
  align-items:center;
  margin-bottom:15px;
}

/* ===== DARK MODE ===== */
body.dark{background:#111;color:#eee;}
body.dark header{background:#1a1a1a;box-shadow:0 2px 5px rgba(255,255,255,0.05);}
body.dark nav button,body.dark nav select,body.dark form button,body.dark button.mark{
  background:#2b6fd0;color:#fff;
}
body.dark nav button:hover,body.dark button.mark:hover{background:#3a82ff;}
body.dark table{background:#1c1c1c;}
body.dark th{background:#2b2b2b;color:#ddd;}
body.dark td{border-bottom:1px solid #333;}
body.dark input,body.dark select{background:#222;color:#eee;border:1px solid #444;}
body.dark .revisada{background:#204d2d;}
body.dark .pendiente{background:#4d4420;}

/* ===== Responsive ===== */
@media(max-width:600px){
  header{flex-direction:column;align-items:flex-start;gap:5px;}
  nav{flex-direction:row;justify-content:flex-start;width:100%;gap:6px;margin-top:5px;}
  form{flex-direction:column;}
  table,th,td{font-size:0.95rem;}
  #historyControls{flex-direction:column;align-items:stretch;gap:10px;}
  #historySection label{width:100%;justify-content:space-between;}
  #historySection select,
  #historySection input[type="text"]{
    flex:1;
    font-size:16px; /* evita zoom automático en móviles */
    padding:12px 14px;
  }
  button.mark{font-size:0.95rem;padding:7px;}
}
</style>
</head>
<body>

<header>
  <h1 id="title">Diki Word Tracker</h1>
  <nav>
    <select id="langSelect">
      <option value="en">English</option>
      <option value="pl">Polski</option>
    </select>
    <button id="newWordBtn"><i class="fa-solid fa-plus"></i></button>
    <button id="historyBtn"><i class="fa-solid fa-clock-rotate-left"></i></button>
    <button id="themeToggle" title="Switch theme"><i class="fa-solid fa-sun"></i></button>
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
    </div>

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
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#newWordBtn').click(()=>{ 
  $('#newWordSection').show(); 
  $('#historySection').hide(); 
});
$('#historyBtn').click(()=>{ 
  $('#newWordSection').hide(); 
  $('#historySection').show(); 
  loadHistory(); 
});

$('#wordForm').submit(function(e){
  e.preventDefault();
  let word=$('#wordInput').val().trim();
  if(!word) return;
  $.post('add_word.php',{word:word},function(data){
    let res=JSON.parse(data);
    if(res.success){
      $('#wordInput').val('');
      alert($('#langSelect').val()==='pl'?'Dodano pomyślnie!':'Added successfully!');
      if($('#historySection').is(':visible')) loadHistory();
    } else { alert(res.message); }
  });
});

function loadHistory(){
  $.getJSON('get_words.php',{
    status:$('#filterSelect').val(),
    search:$('#searchInput').val(),
    order:$('#orderSelect').val()
  },function(data){
    let lang=$('#langSelect').val();
    let tbody='';
    data.forEach(item=>{
      const iconToggle = item.status==='reviewed'
        ? '<i class="fa-solid fa-rotate-left"></i>'
        : '<i class="fa-solid fa-check"></i>';
      const iconDelete = '<i class="fa-solid fa-trash"></i>';
      tbody+=`
        <tr class="${item.status==='reviewed'?'revisada':'pendiente'}">
          <td><a href="${item.url}" target="_blank">${item.word}</a></td>
          <td>${item.status==='reviewed'
            ?(lang==='pl'?'Sprawdzone':'Reviewed')
            :(lang==='pl'?'Do sprawdzenia':'Pending')}</td>
          <td>
            <button class="mark" onclick="toggleStatus(${item.id},'${item.status}')"
              title="${item.status==='reviewed'
                ?(lang==='pl'?'Zmień na: do sprawdzenia':'Mark pending')
                :(lang==='pl'?'Zmień na: sprawdzone':'Mark reviewed')}">
              ${iconToggle}
            </button>
            <button class="mark" onclick="deleteWord(${item.id})"
              title="${lang==='pl'?'Usuń':'Delete'}">${iconDelete}</button>
          </td>
        </tr>`;
    });
    $('#historyTable tbody').html(tbody);
  });
}

function toggleStatus(id,current){
  let newStatus=current==='pending'?'reviewed':'pending';
  $.post('update_word.php',{id:id,status:newStatus},loadHistory);
}
function deleteWord(id){
  let lang=$('#langSelect').val();
  if(confirm(lang==='pl'?'Na pewno chcesz usunąć?':'Are you sure?')){
    $.post('delete_word.php',{id:id},loadHistory);
  }
}

/* ===== LANGUAGE SWITCH ===== */
$('#langSelect').change(function(){
  let lang=$(this).val();
  if(lang==='pl'){
    $('#title').text('Śledzenie słów Diki');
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

/* ===== DARK MODE ===== */
const themeToggle=$('#themeToggle');
function applyTheme(isDark){
  if(isDark){$('body').addClass('dark');themeToggle.html('<i class="fa-solid fa-moon"></i>');}
  else{$('body').removeClass('dark');themeToggle.html('<i class="fa-solid fa-sun"></i>');}
  localStorage.setItem('darkMode',isDark?'1':'0');
}
themeToggle.click(()=>{
  const isDark=!$('body').hasClass('dark');
  applyTheme(isDark);
});
$(document).ready(()=>{
  const saved=localStorage.getItem('darkMode')==='1';
  applyTheme(saved);
});
</script>

</body>
</html>