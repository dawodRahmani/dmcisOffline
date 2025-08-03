import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
// import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
    // server: {
    //     host: '10.10.10.229', // ✅ Your LAN IPv4 address
    //     port: 5173,
    //     strictPort: true,
    //     https: false, // keep http for now
    //     origin: 'http://10.10.10.229:5173', // ✅ Important: overrides the [::] issue
    //   },
    plugins: [
        
        // tailwindcss(),
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js',
                     'resources/css/shamsi-datepicker.css', 'resources/js/shamsi-datepicker.js'
                
            ],
            refresh: true,
            
            
               
              
        }),
    ],
    
});
