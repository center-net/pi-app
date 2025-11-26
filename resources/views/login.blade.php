<!DOCTYPE html>
<html>
<head>
    <title>Pi Login</title>
    <script src="https://sdk.minepi.com/pi-sdk.js"></script>
</head>
<body>

<h2>تسجيل الدخول عبر Pi</h2>

<button id="loginBtn">تسجيل الدخول</button>

<script>
Pi.init({ version: "2.0", sandbox: false });

document.getElementById("loginBtn").onclick = async () => {
    const scopes = ["username", "payments"];
    try {
        const authResult = await Pi.authenticate(scopes, onIncompletePaymentFound);

        // إرسال بيانات المستخدم إلى السيرفر
        const response = await fetch("/api/pi-login", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify(authResult),
        });

        const data = await response.json();
        alert(data.message);

    } catch (err) {
        console.error(err);
        alert("حدث خطأ أثناء تسجيل الدخول!");
    }
};

function onIncompletePaymentFound(payment) {
    console.log("Incomplete payment:", payment);
}
</script>

</body>
</html>
