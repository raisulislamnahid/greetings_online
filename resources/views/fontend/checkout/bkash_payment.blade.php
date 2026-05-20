<!DOCTYPE html>
<html>
<head>
    <title>bKash Payment</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;   
            align-items: center;       
            background: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        .payment-box {
            width: 20%;
            max-width: 700px;
            background: #fff;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        iframe {
            width: 100%;
            height: 600px;
            border: none;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="payment-box">
    <h3>Complete Your bKash Payment{{ session('user_id') }}</h3>

    <iframe id="bkashFrame"></iframe>
</div>

<script>
window.onload = function(){

    let params = new URLSearchParams({
        uid: '12345678',
        flag: 3,
        'client_id' : 89808
    });

    document.getElementById('bkashFrame').src =
        "https://erp.dfnbd.net/API/bkash_pay?" + params.toString();
};

window.addEventListener("message", function(event) {

    if(event.origin !== "https://erp.dfnbd.net") return;

    if(event.data === "DFNSuccessDFN"){
        window.location.href = "/bkash-success";
    }

    if(event.data === "DFNErrorDFN"){
        alert("Payment Failed");
        window.location.href = "/checkout";
    }

});
</script>

</body>
</html>