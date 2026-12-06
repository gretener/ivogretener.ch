"use client";
// Contact form in the contact section of the About page.
// Sends to /kontakt.php on the web host, which emails the message to Ivo.
import { useState, useEffect } from "react";

export default function ContactForm({ f, lang, privacyHref, privacyLabel }) {
  const [state, setState] = useState("idle"); // idle | sending | sent | error
  const [started, setStarted] = useState("");
  useEffect(() => {
    setStarted(String(Date.now()));
    if (new URLSearchParams(location.search).get("sent") === "1") setState("sent");
  }, []);

  async function submit(e) {
    e.preventDefault();
    setState("sending");
    try {
      const res = await fetch("/kontakt.php", { method: "POST", body: new FormData(e.currentTarget), headers: { Accept: "application/json" } });
      const data = await res.json();
      setState(res.ok && data.ok ? "sent" : "error");
    } catch {
      setState("error");
    }
  }

  if (state === "sent") return <p className="form-done" role="status">{f.thanks}</p>;

  return (
    <form className="contact-form" action="/kontakt.php" method="post" onSubmit={submit}>
      <input type="hidden" name="lang" value={lang} />
      <input type="hidden" name="t" value={started} />
      {/* Left empty by people; spam robots fill it in. */}
      <div className="hp" aria-hidden="true"><label>Website <input name="website" tabIndex={-1} autoComplete="off" /></label></div>
      <label><span className="mono">{f.name}</span><input name="name" required maxLength={120} autoComplete="name" /></label>
      <label><span className="mono">{f.email}</span><input name="email" type="email" required maxLength={200} autoComplete="email" /></label>
      <label><span className="mono">{f.message}</span><textarea name="message" required rows={6} maxLength={5000} /></label>
      <div className="form-foot">
        <button className="btn" type="submit" disabled={state === "sending"}>{state === "sending" ? f.sending : f.send}</button>
        <p className="form-note">{f.note} <a href={privacyHref}>{privacyLabel}</a></p>
      </div>
      {state === "error" && <p className="form-error" role="alert">{f.error}</p>}
    </form>
  );
}
