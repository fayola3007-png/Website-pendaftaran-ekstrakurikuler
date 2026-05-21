const searchInput = document.getElementById("searchInput");

if(searchInput){

    searchInput.addEventListener("keyup", function(){

        let filter = searchInput.value.toLowerCase();

        let cards = document.querySelectorAll(".extra-card");

        let found = false;

        cards.forEach(function(card){

            let text = card.innerText.toLowerCase();

            if(text.includes(filter)){

                card.style.display = "block";

                card.style.animation = "fadeIn 0.4s ease";

                found = true;

            } else {

                card.style.display = "none";

            }

        });

        let notFound = document.getElementById("notFound");

        if(!found){

            if(!notFound){

                let message = document.createElement("div");

                message.id = "notFound";

                message.className = "text-center mt-5";

                message.innerHTML = `
                    <h5 style="color:#64748b;">
                        Ekstrakurikuler tidak ditemukan
                    </h5>
                `;

                document.getElementById("ekstraContainer")
                .appendChild(message);

            }

        } else {

            if(notFound){

                notFound.remove();

            }

        }

    });

}


const style = document.createElement('style');

style.innerHTML = `
@keyframes fadeIn{
    from{
        opacity: 0;
        transform: translateY(10px);
    }

    to{
        opacity: 1;
        transform: translateY(0);
    }
}
`;

document.head.appendChild(style);