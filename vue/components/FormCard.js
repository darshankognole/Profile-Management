window.FormCard = {
    props: {
        cardId: { type: String, default: "" },
        cardClass: { type: String, default: "w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom" }
    },
    template: `
        <div :id="cardId || null" :class="cardClass">
            <slot></slot>
        </div>
    `
};
