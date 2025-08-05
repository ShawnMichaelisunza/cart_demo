<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <div style="display: flex; gap: 10px; width: 100%;">
    <div style="width: 50%">
    <h1>Request Form</h1>
    <form action="{{ route('req.store') }}" method="post">
        @csrf
        <div style="display: grid;">
        <label for="">Purpose</label>
        <textarea name="purpose" id="" cols="30" rows="5"></textarea>
        </div>
        <br>
        <button type="submit">Save</button>
    </form>
    </div>

    <div style="width: 50%">
        <h1>Request List</h1>
        <a href="{{ route('item.index') }}">Add Item</a>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>PURPPOSE</th>
                <th>ACTIONS</th>
            </tr>

            @foreach ( $requests as $req)
            <tr>
                <td>{{ $req->id }}</td>
                <td>{{ $req->purpose }}</td>
                <td>
                    <a href="{{ route('req.view', encrypt($req->id)) }}">Add Item</a>
                    <a href="{{ route('checkout.index', encrypt($req->id)) }}">View Request</a>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
    </div>
</body>
</html>
