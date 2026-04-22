<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Diki Word Tracker</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{
  font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
  background:#f5f5f5;
  color:#333;
}
header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:10px 20px;
  background:#fff;
  box-shadow:0 2px 5px rgba(0,0,0,0.1);
  position:sticky;
  top:0;
  z-index:100;
}
header h1{font-size:1.5rem;}
nav{display:flex;gap:10px;}
nav button, nav select{
  padding:6px 12px;
  border:none;
  border-radius:8px;
  background:#007aff;
  color:white;
  font-weight:600;
  cursor:pointer;
  font-size:1rem;
}
nav button:hover{background:#005bb5;}
.container{padding:20px;max-width:900px;margin:0 auto;}
form{
  display:flex;
  flex-direction:column;
  gap:10px;
  margin-bottom:20px;
}
form input{
  padding:10px;
  border:1px solid #ccc;
  border-radius:10px;
  font-size:1rem;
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
form button:hover{background:#005bb5;}
table{
  width:100%;
  border-collapse:collapse;
  margin-top:20px;
  background:white;
  border-radius:10px;
  overflow:hidden;
}
th,td{text-align:left;padding:12px;border-bottom:1px solid #eee;font-size:1rem;}
th{background:#f0f0f0;}
.revisada{background:#d4edda;}
.pendiente{background:#fff3cd;}
button.mark{
  padding:5px 8px;
  margin-right:4px;
  border-radius:8px;
  border:none;
  cursor:pointer;
  background:#007aff;
  color:white;
  font-size:0.9rem;
  white-space:nowrap;
}
button.mark:hover{background:#005bb5;}

/* ======= CONTROLES DE HISTORIAL ======= */
#historySection label{
  display:flex;
  align-items:center;
  margin-right:15px;
  font-size:1rem;
  font-weight:500;
  color:#333;
}
#historySection select,
#historySection input[type="text"]{
  padding:8px 12px;
  font-size:1rem;
  border:1px solid #ccc;
  border-radius:10px;
  margin-left:8px;
  color:#333;
  font-family:inherit;
}
#historyControls{
  display:flex;
  flex-wrap:wrap;
  gap:15px;
  align-items:center;
  margin-bottom:15px;
}

/* ===== Responsive ===== */
@media(max-width:600px){
  header{flex-direction:column;align-items:flex-start;gap:5px;}
  nav{flex-direction:row;justify-content:flex-start;width:100%;gap:5px;margin-top:5px;}
  form{flex-direction:column;}
  table,th,td{font-size:0.95rem;}

  #historyControls{flex-direction:column;align-items:stretch;gap:10px;}
  #historySection label{width:100%;justify-content:space-between;}
  #historySection select,
  #historySection input[type="text"]{
    flex:1;
    font-size:16px; /* evita zoom automático en móviles */
    padding:10px 14px;
  }

  button.mark{
    font-size:0.85rem;
    padding:5px 6px;
    margin:2px;
  }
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
    <button id="newWordBtn">New Word</button>
    <button id="historyBtn">History</button>
  </nav>
</header>

<div class="container">
  <div id="newWordSection">
    <form id="wordForm">
      <input type="text" id="wordInput" placeholder="Enter word" required>
      <button type="submit">Add</button>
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
$('#newWordBtn').click(function(){ 
  $('#newWordSection').show(); 
  $('#historySection').hide(); 
});
$('#historyBtn').click(function(){ 
  $('#newWordSection').hide(); 
  $('#historySection').show(); 
  loadHistory(); 
});

$('#wordForm').submit(function(e){
  e.preventDefault();
  let word = $('#wordInput').val().trim();
  if(!word) return;
  $.post('add_word.php', {word:word}, function(data){
    let res = JSON.parse(data);
    if(res.success){
      $('#wordInput').val('');
      alert($('#langSelect').val() === 'pl' ? 'Dodano pomyślnie!' : 'Added successfully!');
      if($('#historySection').is(':visible')) loadHistory();
    } else { 
      alert(res.message); 
    }
  });
});

function loadHistory(){
  $.getJSON('get_words.php', {
    status: $('#filterSelect').val(),
    search: $('#searchInput').val(),
    order: $('#orderSelect').val()
  }, function(data){
    let lang = $('#langSelect').val();
    let tbody='';
    data.forEach(item=>{
      tbody+=`<tr class="${item.status==='reviewed'?'revisada':'pendiente'}">
        <td><a href="${item.url}" target="_blank">${item.word}</a></td>
        <td>${item.status==='reviewed'
          ?(lang==='pl'?'Sprawdzone':'Reviewed')
          :(lang==='pl'?'Do sprawdzenia':'Pending')}</td>
        <td>
          <button class="mark" onclick="toggleStatus(${item.id},'${item.status}')">
            ${item.status==='reviewed'
              ?(lang==='pl'?'Do sprawdzenia':'Mark Pending')
              :(lang==='pl'?'Sprawdzone':'Mark Reviewed')}
          </button>
          <button class="mark" onclick="deleteWord(${item.id})">
            ${lang==='pl'?'Usuń':'Delete'}
          </button>
        </td>
      </tr>`;
    });
    $('#historyTable tbody').html(tbody);
  });
}

function toggleStatus(id,current){
  let newStatus = current==='pending'?'reviewed':'pending';
  $.post('update_word.php',{id:id,status:newStatus},loadHistory);
}

function deleteWord(id){
  let lang = $('#langSelect').val();
  if(confirm(lang==='pl'?'Na pewno chcesz usunąć?':'Are you sure?')){
    $.post('delete_word.php',{id:id},loadHistory);
  }
}

$('#filterSelect,#orderSelect').change(loadHistory);
$('#searchInput').on('input',loadHistory);

$('#langSelect').change(function(){
  let lang=$(this).val();
  if(lang==='pl'){
    $('#title').text('Śledzenie słów Diki');
    $('#wordInput').attr('placeholder','Wpisz słowo');
    $('#newWordBtn').text('Nowe słowo');
    $('#historyBtn').text('Historia');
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
    $('#newWordBtn').text('New Word');
    $('#historyBtn').text('History');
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