function showPaymentFields() {
    var method = document.getElementById("payment_method").value;

    // Ocultar todos
    document.getElementById("card_fields").style.display = "none";
    document.getElementById("card_expiry").style.display = "none";
    document.getElementById("card_cvv").style.display = "none";
    document.getElementById("phone_fields").style.display = "none";
    document.getElementById("transfer_fields").style.display = "none";

    // Mostrar según método
    if (method === "tarjeta") {
        document.getElementById("card_fields").style.display = "block";
        document.getElementById("card_expiry").style.display = "block";
        document.getElementById("card_cvv").style.display = "block";
    }

    if (method === "yape" || method === "plin") {
        document.getElementById("phone_fields").style.display = "block";
    }

    if (method === "transferencia") {
        document.getElementById("transfer_fields").style.display = "block";
    }
}

function validatePayment() {
    let method = document.getElementById("payment_method").value;

    if (method == "tarjeta") {
        if (document.querySelector("[name='card_number']").value.trim() === ""
            || document.querySelector("[name='card_exp']").value.trim() === ""
            || document.querySelector("[name='card_cvv']").value.trim() === "") {
            alert("Complete todos los datos de tarjeta.");
            return false;
        }
    }

    if (method === "yape" || method === "plin") {
        if (document.querySelector("[name='phone_number']").value.trim() === "") {
            alert("Ingrese el número de celular.");
            return false;
        }
    }

    if (method === "transferencia") {
        if (document.querySelector("[name='transaction_code']").value.trim() === "") {
            alert("Ingrese el código de operación.");
            return false;
        }
    }
    return true;
}
