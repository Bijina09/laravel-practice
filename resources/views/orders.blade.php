<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Orders</h1>
    <ul>
        @foreach ($orders as $order)
            <li> {{ $order['customer'] }}: {{ $order['quantity'] }} x {{ $order['item'] }}</li>
        @endforeach



    </ul>
</body>
</html>