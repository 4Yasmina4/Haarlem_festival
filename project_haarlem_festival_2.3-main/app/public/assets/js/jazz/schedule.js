function showDay(day, el) {
    document.querySelectorAll(".daySchedule")
        .forEach(d => d.style.display = "none");

    document.getElementById("day-" + day).style.display = "block";

    document.querySelectorAll("#dayMenu button")
        .forEach(b => b.classList.remove("active"));

    el.classList.add("active");

    createTimeLine(day);
}

function createTimeLine(day){

    const sessions = allDays[day];
    if (!sessions) return;

    const container = document.querySelector("#day-" + day + " .timeline");
    container.innerHTML = "";

    const hourHeight = 200;

    const startHour = Math.min(...sessions.map(s => new Date(s.startTime).getHours()));
    const endHour   = Math.max(...sessions.map(s => new Date(s.endTime).getHours()));

    const locations = [...new Set(sessions.map(s => s.location))];

    container.style.gridTemplateColumns = `80px repeat(${locations.length}, 1fr)`;

    // ===== TIJD KOLOM =====

    const timeColumn = document.createElement("div");
    timeColumn.className = "timeColumn";
    const timeHeader = document.createElement("div");
    timeHeader.className = "timeHeader";
    timeColumn.appendChild(timeHeader);

    for(let h=startHour; h<=endHour; h++){
        const time = document.createElement("div");
        time.className = "time";
        time.textContent = h + ":00";
        timeColumn.appendChild(time);
    }

    container.appendChild(timeColumn);

    // ===== LOCATIE KOLOMMEN =====

    const columns = {};

    locations.forEach(loc => {

        const col = document.createElement("div");
        col.className = "locationColumn";

        const header = document.createElement("div");
        header.className = "scheduleHeader";
        header.textContent = loc;

        col.appendChild(header);

        columns[loc] = col;
        container.appendChild(col);

    });

    // ===== SESSIONS =====

    sessions.forEach(session => {

        const start = new Date(session.startTime);
        const end   = new Date(session.endTime);

        const startMinutes = start.getHours()*60 + start.getMinutes();
        const endMinutes   = end.getHours()*60 + end.getMinutes();

        const dayStartMinutes = startHour * 60;

        const top = 60 + ((startMinutes - dayStartMinutes)/60) * hourHeight;
        const height = ((endMinutes - startMinutes)/60) * hourHeight;

        const block = document.createElement("a");
        block.className = "session";
        block.innerHTML = "€" + session.price.toFixed(2) + "<br>" + session.sessionName;
        block.href = `/jazz/session/${session.sessionId}`;

        block.style.top = top + "px";
        block.style.height = height + "px";

        columns[session.location].appendChild(block);
    });
}


// automatisch eerste dag laden
document.addEventListener("DOMContentLoaded", () => {
    const firstDay = Object.keys(allDays)[0];
    if (firstDay) createTimeLine(firstDay);
});