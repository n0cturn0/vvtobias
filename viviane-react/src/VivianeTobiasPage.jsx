import { useEffect } from 'react';
import Nav from './components/Nav';
import Hero from './components/Hero';
import About from './components/About';
import Projects from './components/Projects';
import Contact from './components/Contact';
import Footer from './components/Footer';
import './styles/main.css';

export default function VivianeTobiasPage({ config }) {
  useEffect(() => {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (e.isIntersecting) {
            e.target.classList.add('in');
            io.unobserve(e.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -60px 0px' }
    );

    // Exclude elements already marked .in from the initial hero render
    document.querySelectorAll('.reveal:not(.in)').forEach((el) => io.observe(el));

    return () => io.disconnect();
  }, []);

  return (
    <>
      <Nav config={config} />
      <Hero config={config} />
      <About config={config} />
      <Projects config={config} />
      <Contact config={config} />
      <Footer config={config} />
    </>
  );
}
