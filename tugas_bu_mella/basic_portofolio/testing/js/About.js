const FACTS = [
  { label: "Date of Birth", value: PROFILE.dob, icon: "fa-solid fa-calendar" },
  { label: "Gender", value: PROFILE.gender, icon: "fa-solid fa-user" },
  { label: "Education", value: PROFILE.school, icon: "fa-solid fa-graduation-cap" },
  { label: "Nationality", value: PROFILE.nationality, icon: "fa-solid fa-earth-asia" },
];

function About() {
  return h(
    "section",
    { id: "about", className: "py-24 px-4 sm:px-6" },
    h(
      "div",
      { className: "max-w-6xl mx-auto" },
      h(SectionHeading, { eyebrow: "about.md", title: "About Me" }),
      h(
        "div",
        { className: "grid grid-cols-1 lg:grid-cols-12 gap-10 items-start" },
        h(
          "div",
          { className: "lg:col-span-5" },
          h(
            "div",
            { className: "rounded-lg border border-line bg-surface p-2 shadow-sm" },
            h("img", {
              src: "img/aboutme.jpeg",
              alt: PROFILE.name,
              className: "w-full h-auto rounded-md object-cover max-h-[440px] bg-paper-dim",
              onError: (e) => {
                e.currentTarget.onerror = null;
                e.currentTarget.src = "https://via.placeholder.com/500x600/EFEDE6/1B1D1F?text=aboutme.jpeg";
              },
            })
          )
        ),
        h(
          "div",
          { className: "lg:col-span-7" },
          h(
            "div",
            { className: "rounded-lg border border-line bg-surface overflow-hidden" },
            h(
              "div",
              { className: "flex items-center gap-2 px-4 py-2.5 border-b border-line bg-paper-dim font-mono text-[11px] text-ink-faint" },
              h("i", { className: "fa-brands fa-markdown text-ink-soft" }),
              " README.md"
            ),
            h(
              "div",
              { className: "p-6 sm:p-8 space-y-5" },
              h("h3", { className: "font-display font-bold text-2xl text-ink" }, "Passionate Software Engineering Student"),
              PROFILE.bio.map((p, i) =>
                h(
                  "p",
                  { key: i, className: "leading-relaxed " + (i === 0 ? "text-ink-soft" : "text-ink-faint text-sm") },
                  p
                )
              ),
              h(
                "div",
                { className: "grid grid-cols-1 sm:grid-cols-2 gap-4 pt-5 border-t border-line" },
                FACTS.map((f) =>
                  h(
                    "div",
                    { key: f.label, className: "flex items-center gap-3" },
                    h(
                      "span",
                      { className: "w-8 h-8 rounded-md bg-keyword-soft text-keyword flex items-center justify-center shrink-0" },
                      h("i", { className: f.icon + " text-sm" })
                    ),
                    h(
                      "div",
                      { className: "leading-tight" },
                      h("span", { className: "block text-[11px] font-mono text-ink-faint" }, f.label),
                      h("span", { className: "font-semibold text-ink text-sm" }, f.value)
                    )
                  )
                )
              )
            )
          )
        )
      )
    )
  );
}
