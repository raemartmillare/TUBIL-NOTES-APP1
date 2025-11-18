<!DOCTYPE html>
<html>
<head>
    <title>Notes App</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5eaff; /* very light purple */
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }

        h1, h2 {
            text-align: center;
            color: #663399; /* purple */
        }

        a {
            color: #663399;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .btn {
            display: inline-block;
            background: #8f5cff;
            color: white !important;
            padding: 8px 14px;
            border-radius: 6px;
            margin-right: 10px;
            text-align: center;
            min-width: 80px;
        }

        .btn:hover {
            background: #7a4ad4;
        }

        /* FIXED TABLE ALIGNMENT */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            table-layout: fixed; /* forces equal column alignment */
        }

        table th {
            background: #663399;
            color: white;
            padding: 10px;
            text-align: center; /* center header text */
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center; /* center all table rows */
            vertical-align: middle;
        }

        form {
            display: inline;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
        }

        button {
            background: #663399;
            color: white;
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #532d99;
        }

        /* Utility classes */
        .left {
            text-align: left !important;
        }

        .center {
            text-align: center;
            display: flex;
            justify-content: center;
        }

    </style>
</head>
<body>

<div class="container">
    @yield('content')
</div>

</body>
</html>
