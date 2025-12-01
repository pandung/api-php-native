<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>API Contract</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fffaf0;
      text-align: center;
    }
    h1 {
      color: #333;
      margin-top: 30px;
    }
    table {
      border-collapse: collapse;
      width: 80%;
      margin: 20px auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    th, td {
      border: 1px solid #333;
      padding: 10px;
      text-align: left;
    }
    th {
      background-color: #f2f2f2;
    }
    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
  </style>
</head>
<body>

  <h1>API Contract</h1>

  <table>
    <tr>
      <th>Endpoint</th>
      <th>Method</th>
      <th>Autentikasi</th>
      <th>Param/Body</th>
      <th>Response</th>
    </tr>
    <tr>
      <td>/api/v1/users</td>
      <td>GET</td>
      <td>Bearer</td>
      <td>page, per_page</td>
      <td>{data{.....}, meta{.....}}</td>
    </tr>
    <tr>
      <td>/api/v1/users/{id}</td>
      <td>GET</td>
      <td>Bearer</td>
      <td>path:id</td>
      <td>{data{....}}</td>
    </tr>
    <tr>
      <td>/api/v1/users</td>
      <td>POST</td>
      <td>Bearer (admin)</td>
      <td>{name,email,password,role}</td>
      <td>created 201</td>
    </tr>
    <tr>
      <td>/api/v1/auth/login</td>
      <td>POST</td>
      <td>-</td>
      <td>{email,password}</td>
      <td>{token}</td>
    </tr>
    <tr>
      <td>/api/v1/health</td>
      <td>GET</td>
      <td>Bearer</td>
      <td>-</td>
      <td>{meta{...}}</td>
    </tr>
    <tr>
      <td>/api/v1/contract</td>
      <td>GET</td>
      <td>Bearer</td>
      <td>-</td>
      <td>{meta{.....}}</td>
    </tr>
    <tr>
      <td>/api/v1/version</td>
      <td>GET</td>
      <td>Bearer</td>
      <td>-</td>
      <td>{meta{.....}}</td>
    </tr>
    <tr>
      <td>/api/v1/users/{id}</td>
      <td>PUT</td>
      <td>Bearer</td>
      <td>-</td>
      <td>{data{.....}}</td>
    </tr>
    <tr>
      <td>/api/v1/users/{id}</td>
      <td>DELETE</td>
      <td>-</td>
      <td>-</td>
      <td>-</td>
    </tr>
  </table>
<footer>by:Selpina Jeni</footer>
</body>
</html>