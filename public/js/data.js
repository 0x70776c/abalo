var data = {
    'produkte': [
        { name: 'Ritterburg', preis: 59.99, kategorie: 1, anzahl: 3 },
        { name: 'Gartenschlau 10m', preis: 6.50, kategorie: 2, anzahl: 5 },
        { name: 'Robomaster' ,preis: 199.99, kategorie: 1, anzahl: 2 },
        { name: 'Pool 250x400', preis: 250, kategorie: 2, anzahl: 8 },
        { name: 'Rasenmähroboter', preis: 380.95, kategorie: 2, anzahl: 4 },
        { name: 'Prinzessinnenschloss', preis: 59.99, kategorie: 1, anzahl: 5 }
    ],
    'kategorien': [
        { id: 1, name: 'Spielzeug' },
        { id: 2, name: 'Garten' }
    ]
};



function  getMaxPreis(dta){
    let temp = Number.MIN_SAFE_INTEGER;
    let name ="";

    dta.forEach( item=>{

        if(item.preis > temp) {
            temp = item.preis;
            name = item.name;
        }
    })

    return name;
}
 console.log("Das teuerste Produkt ist:", getMaxPreis(data.produkte));



function  getMinPreisProdukt(dta){
    let temp = Number.MAX_SAFE_INTEGER;
    let obj;

    dta.forEach( item=>{

        if(item.preis < temp) {
            temp = item.preis;
            obj = item;
        }
    })

    return obj;
}
console.log("Das günstigste Produkt ist:", getMinPreisProdukt(data.produkte));



function  getPreisSum(dta){
    let sum = 0;

    dta.forEach( item=>{
        sum += item.preis;
    })

    return sum;
}
console.log("Die Summe ist:", getPreisSum(data.produkte));

function  getGesamtWert(dta){
    let sum = 0;

    dta.forEach( item=>{
        sum += item.preis * item.anzahl;
    })

    return sum;
}
console.log("Gesamtwert ist:", getGesamtWert(data.produkte));



function  getAnzahlProdukteOfKategorie(dta,cat){
    let id = 1;
    if(cat === "Garten") id = 2;
    let sum = 0;
    dta.forEach( item=>{
        if(item.kategorie === id){
            sum += item.anzahl;
        }
    })

    return sum;
}
console.log("Gesamtwert ist:", getAnzahlProdukteOfKategorie(data.produkte,"Garten"));

