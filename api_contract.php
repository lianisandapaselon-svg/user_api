<?php
// File: api_contract.php (Versi Tema Hijau)

$contracts = [
  [
    'Endpoint' => '/api/v1/health',
    'Method' => 'GET',
    'ParamsBody' => '-',
    'Response' => '{ "status":"ok", "time":"2025-11-10T09:00:00+08:00" }'
  ],
  [
    'Endpoint' => '/api/v1/users',
    'Method' => 'GET',
    'ParamsBody' => '?page=1&per_page=10',
    'Response' => '{ "data":[{...}], "meta":{...} }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'GET',
    'ParamsBody' => '-',
    'Response' => '{ "id":1, "username":"Admin", "email":"admin@gmail.com" }'
  ],
  [
    'Endpoint' => '/api/v1/users',
    'Method' => 'POST',
    'ParamsBody' => '{ "username":"Lia sanda paselon", "email":"Lia sanda paselon@gmail.com", "password":"050605" }',
    'Response' => '{ "success":true, "message":"User berhasil ditambahkan" }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'PUT',
    'ParamsBody' => '{ "username":"lianiii Update", "email":"lia06.ponno@gmail.com" }',
    'Response' => '{ "success":true, "message":"User berhasil diupdate" }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'DELETE',
    'ParamsBody' => '-',
    'Response' => '{ "deleted":true }'
  ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contract API v1 - PHP Native</title>
  <style>
    body { 
      font-family: Arial, sans-serif; 
      padding: 20px;
      margin: 0; 
      background: linear-gradient(to bottom right, #e8f5e9, #a5d6a7);
    }
    h2 {
      text-align: center;
      color: #1b5e20; /* hijau tua */
      margin-bottom: 20px;
      text-transform: uppercase;
    }
    table { 
      width: 100%; 
      border-collapse: collapse; 
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      background-color: #ffffff;
      border-radius: 8px;
      overflow: hidden;
    }
    thead th {
      background-color: #43a047; /* hijau daun */
      color: white;
      text-align: left;
      padding: 12px 15px;
      border: 1px solid #388e3c;
    }
    tbody td { 
      text-align: left; 
      padding: 12px 15px; 
      border: 1px solid #c8e6c9; 
      vertical-align: top; 
      font-size: 14px;
      color: #2e7d32;
    }
    tbody tr:nth-child(even) {
      background-color: #f1f8e9;
    }
    tbody tr:hover {
      background-color: #dcedc8;
    }
    pre { 
      margin: 0; 
      white-space: pre-wrap; 
      word-wrap: break-word; 
      background-color: #e8f5e9; 
      padding: 6px;
      border-radius: 4px;
      border-left: 3px solid #66bb6a;
      color: #1b5e20;
    }
    p.footer {
      text-align: center;
      margin-top: 30px;
      color: #33691e;
      font-size: 13px;
    }
    td:nth-child(2) {
      font-weight: bold;
      text-transform: uppercase;
      color: #2e7d32; /* hijau tua */
    }
  </style>
</head>
<body>
  <h2>Contract API v1 – PHP Native</h2>
  <table>
    <thead>
      <tr>
        <th>Endpoint</th>
        <th>Method</th>
        <th>Params/Body</th>
        <th>Respon</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($contracts as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['Endpoint']) ?></td>
        <td><?= htmlspecialchars($c['Method']) ?></td>
        <td><pre><?= htmlspecialchars($c['ParamsBody']) ?></pre></td>
        <td><pre><?= htmlspecialchars($c['Response']) ?></pre></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="footer">Versi API: v1.0.0 | Dibuat oleh <strong>Lia Sanda Paselon</strong> – Pemrograman Jaringan © <?= date('Y') ?></p>
</body>
</html>
