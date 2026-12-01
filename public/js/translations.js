async function translateSite(language) {
    localStorage.setItem("portfolio-language", language);
    if (language === "fr") {
        window.location.reload();
        return;
    }

    document.documentElement.lang = language;
    const walker = document.createTreeWalker(document.documentElement, NodeFilter.SHOW_TEXT);
    const nodes = [];

    while (walker.nextNode()) {
        const node = walker.currentNode;
        if (node.parentElement.closest("script, style, a[href^='mailto:']") || !node.nodeValue.trim()) {
            continue;
        }
        nodes.push(node);
    }

    try {
        for (let index = 0; index < nodes.length; index += 20) {
            const batch = nodes.slice(index, index + 20);
            const response = await fetch("/api/translate", {
                method: "POST",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify({texts: batch.map(node => node.nodeValue.trim())})
            });
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.error || "Service de traduction indisponible.");
            }

            batch.forEach((node, batchIndex) => {
                const text = node.nodeValue;
                const leading = text.match(/^\s*/)[0];
                const trailing = text.match(/\s*$/)[0];
                node.nodeValue = leading + result.translations[batchIndex] + trailing;
            });
        }
    } catch (error) {
        localStorage.setItem("portfolio-language", "fr");
        window.alert(`La traduction a échoué : ${error.message}`);
        window.location.reload();
    }
}

document.querySelectorAll("[data-locale]").forEach(link => {
    link.addEventListener("click", event => {
        event.preventDefault();
        translateSite(link.dataset.locale);
    });
});

if (localStorage.getItem("portfolio-language") === "en") {
    translateSite("en");
}
