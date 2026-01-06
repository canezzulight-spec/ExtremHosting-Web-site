// Configurare pentru site-ul InvisionRomania
// Acest fiÈ™ier conÈ›ine variabile de configurare ce ar trebui pÄƒstrate private
// ÃŽntr-o implementare realÄƒ, aceste date ar trebui pÄƒstrate pe server

const CONFIG = {
    // Webhook URLs pentru sisteme de platÄƒ
    WEBHOOK_URLS: {
        PAYPAL: "https://discord.com/api/webhooks/1457714752628195470/MZ8CYnzyxhrAWvPJTuBr-R2j5oVSF5LjQczwuv6dV64fe4BjQi2ELBif1S5xTMXnkkre",
        REVOLUT: "https://discord.com/api/webhooks/1457714752628195470/MZ8CYnzyxhrAWvPJTuBr-R2j5oVSF5LjQczwuv6dV64fe4BjQi2ELBif1S5xTMXnkkre",
        PAYSAFE: "https://discord.com/api/webhooks/1457714752628195470/MZ8CYnzyxhrAWvPJTuBr-R2j5oVSF5LjQczwuv6dV64fe4BjQi2ELBif1S5xTMXnkkre"
    },
    
    // ParolÄƒ admin (hash SHA-256)
    ADMIN: {
        // Hashul SHA-256 pentru "InvisionAdmin2023" 
        // Regenerat pentru compatibilitate cu algoritmul din aplicaÈ›ie
        PASSWORD_HASH: "76cc31b2e0fa4e0b4bcf5e156181f7a0361f1f7d3e23fcb4f7dfcee784b094e0" 
    },
    
    // Configurarea PayPal (dacÄƒ este necesarÄƒ Ã®n viitor)
    PAYPAL: {
        CLIENT_ID: ""
    }
}; 