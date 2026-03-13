<!DOCTYPE html>
<html>
<head>

<title>Document Generator</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/handsontable/dist/handsontable.full.min.css"/>

<script src="https://cdn.jsdelivr.net/npm/handsontable/dist/handsontable.full.min.js"></script>

<meta name="csrf-token" content="{{ csrf_token() }}">

<style>

body{
font-family:"Times New Roman";
padding:40px;
}

#sheet{
width:900px;
margin:auto;
}

button{
margin-top:20px;
padding:10px 20px;
cursor:pointer;
}

</style>

</head>

<body>

<h2 style="text-align:center">National Irrigation Administration</h2>

<div style="margin-bottom:20px">

<select id="municipality">

<option value="">Municipality</option>

<option>Agno</option>
<option>Aguilar</option>
<option>Alaminos</option>
<option>Alcala</option>
<option>Anda</option>
<option>Asingan</option>
<option>Balungao</option>
<option>Bani</option>
<option>Basista</option>
<option>Bautista</option>
<option>Bayambang</option>
<option>Binalonan</option>
<option>Binmaley</option>
<option>Bolinao</option>
<option>Bugallon</option>
<option>Burgos</option>
<option>Calasiao</option>
<option>Dagupan</option>
<option>Dasol</option>
<option>Infanta</option>
<option>Labrador</option>
<option>Laoac</option>
<option>Lingayen</option>
<option>Mabini</option>
<option>Malasiqui</option>
<option>Manaoag</option>
<option>Mangaldan</option>
<option>Mangatarem</option>
<option>Mapandan</option>
<option>Natividad</option>
<option>Pozorrubio</option>
<option>Rosales</option>
<option>San Carlos</option>
<option>San Fabian</option>
<option>San Jacinto</option>
<option>San Manuel</option>
<option>San Nicolas</option>
<option>San Quintin</option>
<option>Santa Barbara</option>
<option>Santa Maria</option>
<option>Santo Tomas</option>
<option>Sison</option>
<option>Sual</option>
<option>Tayug</option>
<option>Umingan</option>
<option>Urbiztondo</option>
<option>Urdaneta</option>
<option>Villasis</option>

</select>

<b>Pangasinan</b>

</div>

<div id="sheet"></div>

<div style="margin-top:20px;font-size:18px">

<b>Overall Total:</b>
<span id="grandTotal">0.00</span>

</div>

<br>

<label><b>Save As:</b></label>

<select id="fileType">
<option value="pdf">PDF</option>
<option value="docx">DOCX</option>
<option value="excel">Excel</option>
<option value="jpg">JPG</option>
</select>

<button onclick="saveData()">Save</button>

<script>

const categories = @json($categories);

const container = document.getElementById('sheet');

const hot = new Handsontable(container, {

data: [],

minRows:20,

rowHeaders:true,

stretchH:'all',

colHeaders:[
'Category',
'Item Name',
'Qty',
'Price',
'Total'
],

columns:[

{
type:'autocomplete',
source:categories,
strict:false,
filter:true
},

{
type:'text'
},

{
type:'numeric'
},

{
type:'numeric'
},

{
type:'numeric',
readOnly:true
}

],

licenseKey:'non-commercial-and-evaluation',

afterChange:function(changes,source){

if(!changes || source === 'loadData' || source === 'calc') return;

let rows = hot.countRows();

for(let r=0;r<rows;r++){

let qty = parseFloat(hot.getDataAtCell(r,2));
let price = parseFloat(hot.getDataAtCell(r,3));

let total = '';

if(!isNaN(qty) && !isNaN(price)){
total = qty * price;
}

hot.setDataAtCell(r,4,total,'calc');

}

updateGrandTotal();

}

});


function updateGrandTotal(){

let grandTotal = 0;

let rows = hot.countRows();

for(let r=0;r<rows;r++){

let val = parseFloat(hot.getDataAtCell(r,4));

if(!isNaN(val)){
grandTotal += val;
}

}

document.getElementById("grandTotal").innerText = grandTotal.toFixed(2);

}


function saveData(){

let raw = hot.getData();

let rows = raw.filter(r => r.some(c => c !== null && c !== ''));

let municipality = document.getElementById("municipality").value;

if(!municipality){

alert("Please select a municipality");

return;

}

let type = document.getElementById("fileType").value;

fetch('/save-document',{

method:'POST',

headers:{
'Content-Type':'application/json',
'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
},

body:JSON.stringify({

municipality:municipality,
rows:rows

})

})

.then(res=>res.json())

.then(data=>{

if(data.success){

window.open('/document/export/'+data.document_id+'/'+type,'_blank');

}

});

}

</script>

</body>
</html>
