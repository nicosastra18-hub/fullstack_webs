<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                animation: {
                    "float": "floatY 3s ease-in-out infinite",
                    "fade-in-up": "fadeInUpTw .6s cubic-bezier(0.16,1,0.3,1) forwards",
                    "wiggle": "wiggleTw .5s ease-in-out",
                    "scale-in": "scaleInTw .3s cubic-bezier(0.16,1,0.3,1) forwards",
                },
                keyframes: {
                    floatY: { "0%,100%": { transform: "translateY(0)" }, "50%": { transform: "translateY(-8px)" } },
                    fadeInUpTw: { "0%": { opacity: 0, transform: "translateY(18px)" }, "100%": { opacity: 1, transform: "translateY(0)" } },
                    wiggleTw: { "0%,100%": { transform: "rotate(0deg)" }, "25%": { transform: "rotate(-6deg)" }, "75%": { transform: "rotate(6deg)" } },
                    scaleInTw: { "0%": { opacity: 0, transform: "scale(.9)" }, "100%": { opacity: 1, transform: "scale(1)" } },
                },
            },
        },
    };
</script>
