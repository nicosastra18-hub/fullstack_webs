function Experience() {
  return h(
    "section",
    { id: "experience", className: "py-24 px-4 sm:px-6 bg-paper-dim/60 border-y border-line" },
    h(
      "div",
      { className: "max-w-4xl mx-auto" },
      h(SectionHeading, { eyebrow: "experience.sh", title: "Work Experience" }),
      h(
        "div",
        { className: "space-y-5" },
        PROFILE.experience.map((exp) =>
          h(
            "div",
            { key: exp.title, className: "rounded-lg border border-line bg-surface overflow-hidden" },
            h(
              "div",
              { className: "flex items-center gap-2 px-4 py-2.5 border-b border-line bg-paper font-mono text-[11px] text-ink-faint" },
              h("i", { className: "fa-solid fa-terminal text-ink-soft" }),
              " $ ./run-experience.sh"
            ),
            h(
              "div",
              { className: "p-6 sm:p-8" },
              h(
                "div",
                { className: "flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-4" },
                h(
                  "div",
                  null,
                  h("h3", { className: "font-display font-bold text-xl text-ink" }, exp.title),
                  h("p", { className: "text-keyword font-mono text-sm mt-1" }, exp.subtitle)
                ),
                h(
                  "span",
                  { className: "self-start px-3 py-1 rounded-full bg-func-soft text-func text-[11px] font-mono font-medium shrink-0" },
                  exp.tag
                )
              ),
              h("p", { className: "text-ink-soft text-sm leading-relaxed" }, exp.desc)
            )
          )
        )
      )
    )
  );
}
