<!DOCTYPE html>
<html>
<head>
    <style>

        body{
            font-family: "Times New Roman";
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th,td{
            border:1px solid black;
            padding:5px;
            text-align:left;
        }

        th{
            background:#eee;
        }

    </style>
</head>

<body>

<h2 style="text-align:center">National Irrigation Administration</h2>

<p>
Municipality: {{ $document->municipality }}, Pangasinan
</p>

<table>

<tr>
<th>Category</th>
<th>Item</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
</tr>

@foreach($rows as $row)

<tr>
<td>{{ $row->category->name }}</td>
<td>{{ $row->name }}</td>
<td>{{ $row->qty }}</td>
<td>{{ $row->price }}</td>
<td>{{ $row->total }}</td>
</tr>

@endforeach

</table>

<h3>Overall Total: {{ $grandTotal }}</h3>

</body>
</html>
