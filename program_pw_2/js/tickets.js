function submitTickets() {
    let aantal = document.getElementById('aantal-kaarten').value; 
    let kortingskaart = document.getElementById('kortingskaart').checked;
    
    let prijsNormaal = 15;
    let prijsKorting = 10;

    let totaal = 0;

    if (kortingskaart){
        totaal = aantal * prijsKorting;
    }
    else if (!kortingskaart) {
        totaal = aantal * prijsNormaal;
    }

    showTicketInfo(aantal, totaal, kortingskaart);
}

function showTicketInfo(aantal, totaal, kortingskaart) {
    let ticketsSection = document.getElementById('kaarten');
    let bestelInfo = document.getElementById('besteld');
    
    ticketsSection.style.display = "flex"
    ticketsSection.style.flexFlow = "row wrap"

    // formulier op display none, bestelling op display block
    document.getElementById("formulier").style.display = "none";
    document.getElementById("bestelling").style.display = "block";

    //bestelinfo in 2 p tags invoegen
    const pReservering = document.createElement("p");
    
    if (aantal == 1) {
        const tekstReservering = document.createTextNode(`U heeft ${aantal} kaart gereserveerd`);
        pReservering.appendChild(tekstReservering); 
    }
    else {
       const tekstReservering = document.createTextNode(`U heeft ${aantal} kaarten gereserveerd`);
        pReservering.appendChild(tekstReservering); 
    }
    
    

    const pPrijs = document.createElement("p");
    const tekstPrijs = document.createTextNode(`Het totaalbedrag van uw bestelling is €${totaal}`);
    pPrijs.appendChild(tekstPrijs);

    bestelInfo.appendChild(pReservering);
    bestelInfo.appendChild(pPrijs);


    //for loop met aantal tickets
    for(let tickets = 0; tickets < aantal; tickets++) {
        //nieuw element <section>
        const sectionTickets = document.createElement("section");
            //nieuw element <div>
        const divTickets = document.createElement("div");  
        divTickets.style.fontSize = "large"
        divTickets.style.margin = "10px"  

            // <h3> en <p>
        const naamTickets = document.createElement("h3");
        const naam = document.createTextNode("Naam: Frida Kahlo");
        naamTickets.appendChild(naam);

        const prijsTickets = document.createElement("h3");
        if (kortingskaart){
            const prijs = document.createTextNode("Prijs: €10,00");
            prijsTickets.appendChild(prijs);
        }
        else if (!kortingskaart) {
            const prijs = document.createTextNode("Prijs: €15,00");
            prijsTickets.appendChild(prijs);
        }

        // append into div
        divTickets.appendChild(naamTickets);
        divTickets.appendChild(prijsTickets);

        
            // <img> qr code
        const qr = document.createElement("img");
        qr.setAttribute("src", "media/images/qrcode.png");
        qr.setAttribute("height", "100");

        //append into section
        sectionTickets.appendChild(divTickets);
        sectionTickets.appendChild(qr);
            //styling section
        sectionTickets.style.border = "#10160f solid 2px"
        sectionTickets.style.display = "flex"
        sectionTickets.style.flexFlow = "row no-wrap"
        sectionTickets.style.justifyContent = "space-between"
        sectionTickets.style.width = "100%"
        sectionTickets.style.margin = "10px 0"
        sectionTickets.style.padding = "5px"
        
        // append <section> into tickets
        ticketsSection.appendChild(sectionTickets);
    }
}
        

// ids
// Formulier
// Kortingskaart
// Aantal-kaarten
// Bestelling