document.addEventListener("DOMContentLoaded", function() {//  Wartet, bis der DOM bereit ist
    const main = document.getElementById('main');

    const form = document.createElement('form');
    form.id = 'article-form';
    form.method = 'POST';
    form.action = '/articles';

    /*
    //quelle hierfür gemini hat beim zwischencheken des codes das hinzugefügt
    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = document.querySelector('meta[name="csrf-token"]').content;
    form.appendChild(csrf);*/


    const nameIn = document.createElement('input');
    nameIn.name = 'name';
    nameIn.id = 'name';
    nameIn.placeholder = 'Name des Artikels';

    const priceIn = document.createElement('input');
    priceIn.name = 'price';
    priceIn.id = 'price';
    priceIn.type = 'number';
    priceIn.placeholder = 'Preis (z.B. 10.50)';

    const descIn = document.createElement('textarea');
    descIn.name = 'description';
    descIn.placeholder = 'Beschreibung...';
    descIn.style.resize = 'none';

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.innerText = 'Speichern';

    const feedback = document.createElement('p');
    feedback.id = 'server-feedback';
    form.appendChild(feedback);

    btn.onclick = () => {
       /* if (!nameIn.value.trim() || priceIn.value <= 0) {
            alert('Bitte einen Namen angeben und einen Preis größer als 0!');
        } else {*/
            //form.submit();
            const request = new XMLHttpRequest();
            request.open('POST', '/articles');
            request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            request.onreadystatechange = () => {
                if (request.readyState === 4) {
                    feedback.innerText = request.responseText;
                    if (request.status === 200) {
                        feedback.style.color = 'green';

                        nameIn.value = '';
                        priceIn.value = '';
                        descIn.value = '';
                    } else {
                        feedback.style.color = 'red';
                    }
                }
            };
            const payload = 'name=' + encodeURIComponent(nameIn.value) +
                '&price=' + priceIn.value +
                '&description=' + encodeURIComponent(descIn.value);

            request.send(payload);
        //}
    };

    form.appendChild(nameIn);
    form.appendChild(priceIn);
    form.appendChild(descIn);
    form.appendChild(btn);

    main.appendChild(form);
});
