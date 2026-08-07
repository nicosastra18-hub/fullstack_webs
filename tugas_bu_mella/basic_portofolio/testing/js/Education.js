function Education() {
  return h(
    "section",
    { id: "education", className: "py-24 px-4 sm:px-6" },
    h(
      "div",
      { className: "max-w-4xl mx-auto" },
      h(SectionHeading, { eyebrow: "education.log", title: "Educational History" }),
      h(
        "div",
        { className: "rounded-lg border border-line bg-surface overflow-hidden" },
        h(
          "div",
          { className: "flex items-center gap-2 px-4 py-2.5 border-b border-line bg-paper-dim font-mono text-[11px] text-ink-faint" },
          h("i", { className: "fa-solid fa-terminal text-ink-soft" }),
          " ~/education.log \u2014 tail -f"
        ),
        h(
          "div",
          { className: "p-4 sm:p-6 space-y-1" },
          PROFILE.education.map((e) =>
            h(
              "div",
              { key: e.school, className: "relative flex items-start gap-4 py-4 border-b border-line last:border-b-0" },
              h(
                "div",
                {
                  className:
                    "w-11 h-11 rounded-md flex items-center justify-center shrink-0 font-mono text-sm " +
                    (e.current ? "bg-ink text-paper" : "bg-paper-dim text-ink-faint"),
                },
                h("i", { className: e.icon })
              ),
              h(
                "div",
                { className: "flex-1 min-w-0" },
                h(
                  "div",
                  { className: "flex flex-wrap items-center gap-2" },
                  h(
                    "span",
                    {
                      className:
                        "text-[10px] font-mono px-2 py-0.5 rounded " +
                        (e.current ? "bg-string-soft text-string" : "bg-paper-dim text-ink-faint"),
                    },
                    e.period
                  ),
                  e.current &&
                    h("span", { className: "text-[10px] font-mono px-2 py-0.5 rounded bg-keyword-soft text-keyword" }, "current")
                ),
                h("h3", { className: "font-display font-bold text-lg text-ink mt-1.5" }, e.school),
                h("p", { className: "text-ink-soft text-sm mt-0.5" }, e.detail)
              )
            )
          )
        )
      )
    )
  );
}
