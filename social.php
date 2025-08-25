<!-- WhatsApp Floating Icon -->
<style>
/* Floating button */
#whatsapp-icon {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 60px;
    height: 60px;
    background-color: #25D366;
    border-radius: 50%;
    text-align: center;
    font-size: 30px;
    color: white;
    cursor: pointer;
    box-shadow: 2px 2px 5px #888;
    z-index: 1000;
    line-height: 60px;
}

/* Chat Box */
#whatsapp-box {
    position: fixed;
    bottom: 90px;
    right: 20px;
    width: 300px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
    display: none;
    flex-direction: column;
    z-index: 1000;
    font-family: Arial, sans-serif;
}

/* Header */
#whatsapp-box-header {
    background-color: #25D366;
    color: white;
    padding: 10px;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
    font-weight: bold;
}

/* Body */
#whatsapp-box-body {
    padding: 15px;
    text-align: center;
}

/* Chat Button */
#whatsapp-chat-btn {
    background-color: #25D366;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
}

#whatsapp-chat-btn:hover {
    background-color: #1ebe57;
}
</style>

<div id="whatsapp-icon">
    <i class="fab fa-whatsapp"></i>
</div>

<div id="whatsapp-box">
    <div id="whatsapp-box-header">Sportaxia</div>
    <div id="whatsapp-box-body">
        <p>How can I help you?</p>
        <button id="whatsapp-chat-btn">Let's Chat</button>
    </div>
</div>


<script>
// Toggle chat box on icon click
document.getElementById('whatsapp-icon').addEventListener('click', function(){
    var box = document.getElementById('whatsapp-box');
    box.style.display = box.style.display === 'flex' ? 'none' : 'flex';
    box.style.flexDirection = 'column';
});

// Open WhatsApp on chat button click
document.getElementById('whatsapp-chat-btn').addEventListener('click', function(){
    var phone = '919876543210'; // Your WhatsApp number
    var message = 'Hello! I would like to chat with you.';
    window.open('https://wa.me/' + phone + '?text=' + encodeURIComponent(message), '_blank');
});
</script>
