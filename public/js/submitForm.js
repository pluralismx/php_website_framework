document.addEventListener('DOMContentLoaded', function() {
    // Obtén todos los formularios con la clase 'contact-form'
    let forms = document.querySelectorAll('Form');
    
    forms.forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault(); // Prevenir el comportamiento predeterminado del formulario

            grecaptcha.ready(async function() {
                const token = await grecaptcha.execute('6LfkrBQqAAAAAN46zzBUTe4hIqkunJ02yTTOtNE8', { action: 'formulario' });
                let formData = new FormData(form);
                formData.append('token', token);

                let url = "https://dentalhousetijuana.com/send-message";

                try {
                    let response = await fetch(url, {
                        method: 'POST',
                        body: formData
                    });
                    if (!response.ok) {
                        throw new Error('Network response was not ok ' + response.statusText);
                    }
                    let responseText = await response.text();
                    let responseData;
                    try {
                        responseData = JSON.parse(responseText);
                    } catch (error) {
                        throw new Error('Error parsing JSON: ' + error.message + ' Response: ' + responseText);
                    }

                    if(responseData.success === true){
                        sendToCRM(form);
                    }
                } catch (error) {
                    console.error('Fetch error: ', error);
                }
            });
        });
    });
    
    function sendToCRM(form) {
        let api = "https://api.nimbus.pluralis.com.mx/api/lead/send/74e3619b594a4fc566066ee28aa019fe5644c5792d7256a1efe781bccc2ddc37";
        let formData = new FormData(form);
    
        // Convertir FormData a un objeto
        let data = {};
        
        formData.forEach((value, key) => {
            data[key] = value;
        });

        formData.append('json', JSON.stringify(data));
    
        fetch(api, {
            method: "POST",
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if(data.status == "success"){
                alert('Thanks for contacting us!');
            }
        })
        .catch(error => {
            console.log('There was a problem with the fetch operation:', error);
        });
    }
});
