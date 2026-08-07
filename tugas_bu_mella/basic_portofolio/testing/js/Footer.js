function Footer() {
  return h(
    "footer",
    { id: "contact", className: "pt-20 pb-8 px-4 sm:px-6 bg-ink text-paper" },
    h(
      "div",
      { className: "max-w-6xl mx-auto" },
      h(
        "div",
        { className: "rounded-lg border border-white/10 bg-white/[0.03] overflow-hidden mb-12" },
        h(
          "div",
          { className: "flex items-center gap-2 px-4 py-2.5 border-b border-white/10 font-mono text-[11px] text-paper/50" },
          h("i", { className: "fa-solid fa-terminal" }),
          " contact.env"
        ),
        h(
          "div",
          { className: "p-6 sm:p-10 grid grid-cols-1 md:grid-cols-2 gap-10" },
          h(
            "div",
            { className: "space-y-4" },
            h("h3", { className: "font-display font-bold text-2xl" }, PROFILE.name),
            h(
              "p",
              { className: "text-paper/60 text-sm leading-relaxed max-w-md" },
              "Feel free to contact me for school projects, web design experiments, or technical inquiries."
            ),
            h(
              "div",
              { className: "space-y-3 pt-2 text-sm" },
              h(
                "a",
                { href: "mailto:" + PROFILE.email, className: "flex items-center gap-3 text-paper/80 hover:text-string transition-colors" },
                h("i", { className: "fa-solid fa-envelope text-string shrink-0" }),
                h("span", { className: "break-all font-mono text-xs" }, PROFILE.email)
              ),
              h(
                "a",
                {
                  href: PROFILE.whatsapp,
                  target: "_blank",
                  rel: "noreferrer",
                  className: "flex items-center gap-3 text-paper/80 hover:text-string transition-colors",
                },
                h("i", { className: "fa-solid fa-phone text-string shrink-0" }),
                h("span", { className: "font-mono text-xs" }, PROFILE.phone)
              ),
              h(
                "div",
                { className: "flex items-start gap-3 text-paper/80" },
                h("i", { className: "fa-solid fa-location-dot text-string mt-1 shrink-0" }),
                h("span", { className: "font-mono text-xs leading-relaxed" }, PROFILE.address)
              )
            )
          ),
          h(
            "div",
            { className: "space-y-4" },
            h("h4", { className: "font-mono text-xs text-paper/50" }, "// social_links"),
            h(
              "div",
              { className: "flex flex-wrap gap-3" },
              PROFILE.socials.map((s) =>
                h(
                  "a",
                  {
                    key: s.name,
                    href: s.href,
                    target: "_blank",
                    rel: "noreferrer",
                    className:
                      "px-4 py-2.5 rounded-md border border-white/10 text-sm text-paper/80 hover:text-string hover:border-string/40 transition-colors flex items-center gap-2 font-mono",
                  },
                  h("i", { className: s.icon }),
                  " " + s.name
                )
              )
            ),
            h(
              "a",
              {
                href: PROFILE.whatsapp,
                target: "_blank",
                rel: "noreferrer",
                className:
                  "inline-flex items-center gap-2 mt-2 px-5 py-2.5 rounded-md bg-string text-ink font-mono text-xs font-semibold hover:opacity-90 transition-opacity",
              },
              h("i", { className: "fa-brands fa-whatsapp" }),
              " chat.whatsapp()"
            )
          )
        )
      ),
      h(
        "div",
        { className: "pt-6 border-t border-white/10 text-center text-xs text-paper/40 font-mono" },
        "\u00A9 2026 " + PROFILE.name + ". All rights reserved."
      )
    )
  );
}
