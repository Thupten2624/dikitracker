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
  padding:6px 10px;
  margin-right:5px;
  border-radius:8px;
  border:none;
  cursor:pointer;
  background:#007aff;
  color:white;
  font-size:1rem;
}
button.mark:hover{background:#005bb5;}

/* ======= CONTROLES DE HISTORIAL ======= */
#historySection label{
  display:inline-block;
  margin-right:15px;
  font-size:1rem;
  font-weight:500;
  color:#333;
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

/* ===== Responsive ===== */
@media(max-width:600px){
  header{flex-direction:column;align-items:flex-start;gap:5px;}
  nav{flex-direction:row;justify-content:flex-start;width:100%;gap:5px;margin-top:5px;}
  form{flex-direction:column;}
  table,th,td{font-size:0.95rem;}
  /* Filter/Order/Search en columnas separadas */
  #historySection label{display:block;margin-bottom:12px;}
  #historySection select,
  #historySection input[type="text"]{
    width:100%;
    max-width:100%;
    font-size:16px; /* evita zoom automático en móviles */
    padding:12px 16px;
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
    <button id="newWordBtn">New Word / Nowe słowo</button>
    <button id="historyBtn">History / Historia</button>
  </nav>
</header>

<div class="container">
  <div id="newWordSection">
    <form id="wordForm">
      <input type="text" id="wordInput" placeholder="Enter word / Wpisz słowo" required>
      <button type="submit">Add / Dodaj</button>
    </form>
  </div>

  <div id="historySection" style="display:none;">
    <label>Filter:
      <select id="filterSelect">
        <option value="all">All / Wszystkie</option>
        <option value="pending">Pending / Do sprawdzenia</option>
        <option value="reviewed">Reviewed / Sprawdzone</option>
      </select>
    </label>
    <label>Order:
      <select id="orderSelect">
        <option value="ASC">A-Z</option>
        <option value="DESC">Z-A</option>
      </select>
    </label>
    <label>Search word:
      <input type="text" id="searchInput" placeholder="Search / Szukaj...">
    </label>

    <table id="historyTable">
      <thead>
        <tr>
          <th>Word / Słowo</th>
          <th>Status / Status</th>
          <th>Actions / Akcje</th>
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
    let tbody='';
    data.forEach(item=>{
      tbody+=`<tr class="${item.status==='reviewed'?'revisada':'pendiente'}">
        <td><a href="${item.url}" target="_blank">${item.word}</a></td>
        <td>${item.status==='reviewed'
          ?($('#langSelect').val()==='pl'?'Sprawdzone':'Reviewed')
          :($('#langSelect').val()==='pl'?'Do sprawdzenia':'Pending')}</td>
        <td>
          <button class="mark" onclick="toggleStatus(${item.id},'${item.status}')">
            ${item.status==='reviewed'
              ?($('#langSelect').val()==='pl'?'Do sprawdzenia':'Mark Pending')
              :($('#langSelect').val()==='pl'?'Sprawdzone':'Mark Reviewed')}
          </button>
          <button class="mark" onclick="deleteWord(${item.id})">
            ${$('#langSelect').val()==='pl'?'Usuń':'Delete'}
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
  if(confirm($('#langSelect').val()==='pl'?'Na pewno chcesz usunąć?':'Are you sure?')){
    $.post('delete_word.php',{id:id},loadHistory);
  }
}

$('#filterSelect,#orderSelect').change(loadHistory);
$('#searchInput').on('input',loadHistory);

$('#langSelect').change(function(){
  let lang=$(this).val();
  $('#title').text(lang==='pl'?'Śledzenie słów Diki':'Diki Word Tracker');
  $('#wordInput').attr('placeholder',lang==='pl'?'Wpisz słowo':'Enter word');
  $('#newWordBtn').text(lang==='pl'?'Nowe słowo':'New Word / Nowe słowo');
  $('#historyBtn').text(lang==='pl'?'Historia':'History / Historia');
  loadHistory();
});
</script>

</body>
</html>