<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Client QR Code</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: DejaVu Sans, sans-serif;
    background: #eaf1fb;
    padding: 40px 20px;
  }

  .qr-card {
    width: 440px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 22px;
    border: 1px solid #E5E7EB;
    overflow: hidden;
  }

  .qr-card-header {
    padding: 32px 32px 24px;
    text-align: center;
    position: relative;
    background: #ffffff;
  }

  .dot-grid-left,
  .dot-grid-right {
    position: absolute;
    top: 18px;
    width: 56px;
    height: 56px;
  }

  .dot-grid-left { left: 18px; }
  .dot-grid-right { right: 18px; }

  .dot-grid-left table,
  .dot-grid-right table {
    border-collapse: collapse;
  }

  .dot-grid-left td,
  .dot-grid-right td {
    width: 7px;
    height: 7px;
    padding: 0;
  }

  .dot-grid-left td span,
  .dot-grid-right td span {
    display: block;
    width: 3px;
    height: 3px;
    background: #c4b5fd;
    border-radius: 50%;
    opacity: 0.55;
  }

  .brand-section {
    text-align: center;
    margin-bottom: 24px;
    position: relative;
    z-index: 1;
  }

  .brand-logo img {
    max-width: 140px;
    height: auto;
  }

  .qr-area {
    text-align: center;
    position: relative;
    z-index: 1;
  }

  .qr-purple-box {
    display: inline-block;
    background: #721bff;
    border-radius: 14px;
    padding: 16px;
    width: 220px;
  }

  .qr-white-box {
    background: #ffffff;
    border-radius: 10px;
    padding: 12px;
    text-align: center;
  }

  .qr-white-box img {
    display: block;
    width: 180px;
    height: 180px;
    margin: 0 auto;
  }

  .qr-code-display {
    margin-top: 14px;
    background: #ffffff;
    border-radius: 8px;
    padding: 2px 20px 4px;
    font-size: 24px;
    font-weight: bold;
    letter-spacing: 4px;
    text-align: center;
    color: #070d24;
    display: inline-block;
    width: 180px;
  }

  .divider {
    height: 1px;
    background: #E5E7EB;
    margin: 0;
  }

  .client-name-divider {
    height: 2px;
    width: 40px;
    background: #721bff;
    margin: 4px auto 6px;
  }

  .qr-card-body {
    padding: 28px 32px 20px;
    text-align: center;
    background: #f9fafb;
  }

  .client-icon-wrap {
    width: 56px;
    height: 56px;
    background: #efe7ff;
    border-radius: 16px;
    text-align: center;
    line-height: 56px;
    margin: 0 auto 14px;
  }

  .client-icon-wrap img {
    vertical-align: middle;
    width: 38px;
    height: 38px;
    margin-top: 8px;
  }

  .client-name {
    font-size: 22px;
    font-weight: bold;
    color: #070d24;
    margin-bottom: 2px;
    letter-spacing: -0.3px;
  }

  .client-type {
    font-size: 13px;
    font-weight: 600;
    color: #721bff;
    margin-bottom: 12px;
  }

  .status-pill {
    display: inline-block;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 16px 6px;
    border-radius: 20px;
    margin-bottom: 22px;
  }

  .status-pill.active {
    background: #e4faec;
    color: #1a9d4e;
  }

  .status-pill.inactive {
    background: #ffe5ed;
    color: #ff174d;
  }

  .status-pill .sdot {
    display: inline-block;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    margin-right: 4px;
    margin-top: 5px;
    vertical-align: middle;
  }

  .status-pill.active .sdot { background: #1a9d4e; }
  .status-pill.inactive .sdot { background: #ff174d; }

  .view-client-btn {
    display: block;
    background: #721bff;
    color: #ffffff;
    font-size: 13px;
    font-weight: bold;
    letter-spacing: 2px;
    text-transform: uppercase;
    text-align: center;
    padding: 15px 24px;
    border-radius: 14px;
    border: none;
    text-decoration: none;
  }

  .qr-card-footer {
    padding: 16px 32px;
    text-align: center;
    border-top: 1px solid #f0f0f0;
    background: #ffffff;
  }

  .footer-inner {
    display: inline-block;
  }

  .footer-shield {
    display: inline-block;
    width: 20px;
    height: 20px;
    vertical-align: middle;
  }

  .footer-text {
    font-size: 12px;
    font-weight: 500;
    color: #5b6896;
    vertical-align: middle;
  }
</style>
</head>

<body>
  <div class="qr-card">

    <div class="qr-card-header">
      <table class="dot-grid-left" cellpadding="0" cellspacing="4"><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr></table>

      <table class="dot-grid-right" cellpadding="0" cellspacing="4"><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr><tr>
        <td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td><td><span></span></td>
      </tr></table>

      <div class="brand-section">
        <div class="brand-logo">
          <img src="{{ asset('admin/img/logo-black.png') }}" alt="Syncora Logo">
        </div>
      </div>

      <div class="qr-area">
        <div class="qr-purple-box">
          <div class="qr-white-box">
            <img src="{{ asset('uploads/client_qrcode/'.$client_detail->qrcode_name) }}" alt="QR Code">
          </div>
          <div class="qr-code-display">
            <?php if(isset($client_detail->qrcode_password)) echo $client_detail->qrcode_password; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="divider"></div>

    <div class="qr-card-body">
      <div class="client-icon-wrap">
        <img src="{{ asset('admin/img/building-regular.png') }}" alt="">
      </div>
      <div class="client-name">{{ $client_detail->first_name }} {{ $client_detail->last_name }}</div>
      <div class="client-name-divider"></div>
      <div class="client-type">Client</div>
      <div class="status-pill {{ $client_detail->status == 1 ? 'active' : 'inactive' }}">
        <span class="sdot"></span>{{ $client_detail->status == 1 ? 'Active' : 'Inactive' }}
      </div>
      <a href="{{route('client_details',$client_detail->id)}}" class="view-client-btn">LOGIN</a>
    </div>

    <div class="qr-card-footer">
      <div class="footer-inner">
        <img  class="footer-shield" src="{{ asset('admin/img/shield-halved-solid.png') }}" alt="">
        <span class="footer-text">Scan QR or click button to view client profile.</span>
      </div>
    </div>

  </div>
</body>
</html>
