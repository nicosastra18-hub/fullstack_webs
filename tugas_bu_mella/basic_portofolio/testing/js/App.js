function ScrollTop() {
  const [show, setShow] = useState(false);

  useEffect(() => {
    const onScroll = () => setShow(window.scrollY > 400);
    window.addEventListener("scroll", onScroll);
    return () => window.removeEventListener("scroll", onScroll);
  }, []);

  return h(
    "button",
    {
      "aria-label": "Scroll to top",
      onClick: () => window.scrollTo({ top: 0, behavior: "smooth" }),
      className:
        "fixed bottom-6 right-6 z-50 w-11 h-11 rounded-md bg-ink text-paper flex items-center justify-center shadow-lg transition-all duration-300 hover:bg-keyword " +
        (show ? "opacity-100 translate-y-0" : "opacity-0 translate-y-3 pointer-events-none"),
    },
    h("i", { className: "fa-solid fa-arrow-up text-sm" })
  );
}

function App() {
  return h(
    "div",
    { className: "min-h-screen bg-paper text-ink font-body selection:bg-keyword selection:text-white" },
    h(Navbar),
    h("main", null, h(Hero), h(About), h(Skills), h(Education), h(Experience)),
    h(Footer),
    h(ScrollTop)
  );
}

const root = ReactDOM.createRoot(document.getElementById("root"));
root.render(h(App));
