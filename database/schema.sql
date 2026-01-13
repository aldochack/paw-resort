--
-- PostgreSQL database dump
--

\restrict 2wnHSS9VUYkpKVnlsEkhTvi5Pb9Bpr0a0NrG5DPXrJlriUpXTteepGiYkZAArQP

-- Dumped from database version 16.11 (Ubuntu 16.11-0ubuntu0.24.04.1)
-- Dumped by pg_dump version 16.11 (Ubuntu 16.11-0ubuntu0.24.04.1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: dueno; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.dueno (
    id_dueno integer NOT NULL,
    nombre character varying(50) NOT NULL,
    apellido_paterno character varying(50) NOT NULL,
    apellido_materno character varying(50),
    telefono character varying(15),
    direccion text,
    fecha_registro timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.dueno OWNER TO postgres;

--
-- Name: dueno_id_dueno_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.dueno_id_dueno_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.dueno_id_dueno_seq OWNER TO postgres;

--
-- Name: dueno_id_dueno_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.dueno_id_dueno_seq OWNED BY public.dueno.id_dueno;


--
-- Name: grupo; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.grupo (
    id_grupo integer NOT NULL,
    grupo character varying(255)
);


ALTER TABLE public.grupo OWNER TO postgres;

--
-- Name: horario; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.horario (
    id_horario integer NOT NULL,
    hora_inicio time without time zone NOT NULL,
    hora_fin time without time zone NOT NULL
);


ALTER TABLE public.horario OWNER TO postgres;

--
-- Name: horario_id_horario_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.horario_id_horario_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.horario_id_horario_seq OWNER TO postgres;

--
-- Name: horario_id_horario_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.horario_id_horario_seq OWNED BY public.horario.id_horario;


--
-- Name: mascota; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.mascota (
    id_mascota integer NOT NULL,
    nombre character varying(100) NOT NULL,
    sexo character(1) NOT NULL,
    fecha_nacimiento date,
    id_raza integer NOT NULL,
    id_dueno integer NOT NULL,
    fecha_registro timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT mascota_sexo_check CHECK ((sexo = ANY (ARRAY['M'::bpchar, 'H'::bpchar])))
);


ALTER TABLE public.mascota OWNER TO postgres;

--
-- Name: mascota_id_mascota_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.mascota_id_mascota_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.mascota_id_mascota_seq OWNER TO postgres;

--
-- Name: mascota_id_mascota_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.mascota_id_mascota_seq OWNED BY public.mascota.id_mascota;


--
-- Name: ocupacion_hotel; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.ocupacion_hotel (
    id_ocupacion integer NOT NULL,
    id_tipo integer NOT NULL,
    fecha date NOT NULL,
    id_reservacion integer NOT NULL
);


ALTER TABLE public.ocupacion_hotel OWNER TO postgres;

--
-- Name: ocupacion_hotel_id_ocupacion_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.ocupacion_hotel_id_ocupacion_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.ocupacion_hotel_id_ocupacion_seq OWNER TO postgres;

--
-- Name: ocupacion_hotel_id_ocupacion_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.ocupacion_hotel_id_ocupacion_seq OWNED BY public.ocupacion_hotel.id_ocupacion;


--
-- Name: raza; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.raza (
    id_raza integer NOT NULL,
    nombre character varying(255),
    id_grupo integer,
    seccion character varying(255),
    pais character varying(255),
    url character varying(255),
    imagen character varying(255)
);


ALTER TABLE public.raza OWNER TO postgres;

--
-- Name: raza_tamano; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.raza_tamano (
    id_raza integer NOT NULL,
    id_tamano integer NOT NULL
);


ALTER TABLE public.raza_tamano OWNER TO postgres;

--
-- Name: reservacion; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.reservacion (
    id_reservacion integer NOT NULL,
    fecha date NOT NULL,
    id_servicio integer NOT NULL,
    id_horario integer NOT NULL,
    id_mascota integer NOT NULL,
    id_dueno integer NOT NULL,
    fecha_creacion timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.reservacion OWNER TO postgres;

--
-- Name: reservacion_hotel; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.reservacion_hotel (
    id_reservacion integer NOT NULL,
    id_dueno integer NOT NULL,
    id_tipo integer NOT NULL,
    fecha_inicio date NOT NULL,
    dias integer NOT NULL,
    fecha_fin date NOT NULL,
    fecha_creacion timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT reservacion_hotel_dias_check CHECK ((dias > 0))
);


ALTER TABLE public.reservacion_hotel OWNER TO postgres;

--
-- Name: reservacion_hotel_id_reservacion_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.reservacion_hotel_id_reservacion_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.reservacion_hotel_id_reservacion_seq OWNER TO postgres;

--
-- Name: reservacion_hotel_id_reservacion_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.reservacion_hotel_id_reservacion_seq OWNED BY public.reservacion_hotel.id_reservacion;


--
-- Name: reservacion_id_reservacion_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.reservacion_id_reservacion_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.reservacion_id_reservacion_seq OWNER TO postgres;

--
-- Name: reservacion_id_reservacion_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.reservacion_id_reservacion_seq OWNED BY public.reservacion.id_reservacion;


--
-- Name: servicio; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.servicio (
    id_servicio integer NOT NULL,
    nombre character varying(50) NOT NULL,
    descripcion text
);


ALTER TABLE public.servicio OWNER TO postgres;

--
-- Name: servicio_id_servicio_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.servicio_id_servicio_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.servicio_id_servicio_seq OWNER TO postgres;

--
-- Name: servicio_id_servicio_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.servicio_id_servicio_seq OWNED BY public.servicio.id_servicio;


--
-- Name: tamano; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.tamano (
    id_tamano integer NOT NULL,
    categoria character varying(255)
);


ALTER TABLE public.tamano OWNER TO postgres;

--
-- Name: tipo_habitacion; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.tipo_habitacion (
    id_tipo integer NOT NULL,
    nombre character varying(50) NOT NULL,
    capacidad_diaria integer NOT NULL,
    CONSTRAINT tipo_habitacion_capacidad_diaria_check CHECK ((capacidad_diaria > 0))
);


ALTER TABLE public.tipo_habitacion OWNER TO postgres;

--
-- Name: tipo_habitacion_id_tipo_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.tipo_habitacion_id_tipo_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.tipo_habitacion_id_tipo_seq OWNER TO postgres;

--
-- Name: tipo_habitacion_id_tipo_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.tipo_habitacion_id_tipo_seq OWNED BY public.tipo_habitacion.id_tipo;


--
-- Name: usuario_login; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.usuario_login (
    id_usuario integer NOT NULL,
    correo character varying(100) NOT NULL,
    contrasena_hash text NOT NULL,
    id_dueno integer NOT NULL,
    activo boolean DEFAULT true,
    fecha_creacion timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.usuario_login OWNER TO postgres;

--
-- Name: usuario_login_id_usuario_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.usuario_login_id_usuario_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.usuario_login_id_usuario_seq OWNER TO postgres;

--
-- Name: usuario_login_id_usuario_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.usuario_login_id_usuario_seq OWNED BY public.usuario_login.id_usuario;


--
-- Name: dueno id_dueno; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dueno ALTER COLUMN id_dueno SET DEFAULT nextval('public.dueno_id_dueno_seq'::regclass);


--
-- Name: horario id_horario; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.horario ALTER COLUMN id_horario SET DEFAULT nextval('public.horario_id_horario_seq'::regclass);


--
-- Name: mascota id_mascota; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mascota ALTER COLUMN id_mascota SET DEFAULT nextval('public.mascota_id_mascota_seq'::regclass);


--
-- Name: ocupacion_hotel id_ocupacion; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ocupacion_hotel ALTER COLUMN id_ocupacion SET DEFAULT nextval('public.ocupacion_hotel_id_ocupacion_seq'::regclass);


--
-- Name: reservacion id_reservacion; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservacion ALTER COLUMN id_reservacion SET DEFAULT nextval('public.reservacion_id_reservacion_seq'::regclass);


--
-- Name: reservacion_hotel id_reservacion; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservacion_hotel ALTER COLUMN id_reservacion SET DEFAULT nextval('public.reservacion_hotel_id_reservacion_seq'::regclass);


--
-- Name: servicio id_servicio; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.servicio ALTER COLUMN id_servicio SET DEFAULT nextval('public.servicio_id_servicio_seq'::regclass);


--
-- Name: tipo_habitacion id_tipo; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tipo_habitacion ALTER COLUMN id_tipo SET DEFAULT nextval('public.tipo_habitacion_id_tipo_seq'::regclass);


--
-- Name: usuario_login id_usuario; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuario_login ALTER COLUMN id_usuario SET DEFAULT nextval('public.usuario_login_id_usuario_seq'::regclass);


--
-- Name: dueno dueno_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.dueno
    ADD CONSTRAINT dueno_pkey PRIMARY KEY (id_dueno);


--
-- Name: grupo grupo_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.grupo
    ADD CONSTRAINT grupo_pkey PRIMARY KEY (id_grupo);


--
-- Name: horario horario_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.horario
    ADD CONSTRAINT horario_pkey PRIMARY KEY (id_horario);


--
-- Name: mascota mascota_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mascota
    ADD CONSTRAINT mascota_pkey PRIMARY KEY (id_mascota);


--
-- Name: ocupacion_hotel ocupacion_hotel_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ocupacion_hotel
    ADD CONSTRAINT ocupacion_hotel_pkey PRIMARY KEY (id_ocupacion);


--
-- Name: raza raza_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.raza
    ADD CONSTRAINT raza_pkey PRIMARY KEY (id_raza);


--
-- Name: raza_tamano raza_tamano_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.raza_tamano
    ADD CONSTRAINT raza_tamano_pkey PRIMARY KEY (id_raza, id_tamano);


--
-- Name: reservacion_hotel reservacion_hotel_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservacion_hotel
    ADD CONSTRAINT reservacion_hotel_pkey PRIMARY KEY (id_reservacion);


--
-- Name: reservacion reservacion_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservacion
    ADD CONSTRAINT reservacion_pkey PRIMARY KEY (id_reservacion);


--
-- Name: servicio servicio_nombre_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.servicio
    ADD CONSTRAINT servicio_nombre_key UNIQUE (nombre);


--
-- Name: servicio servicio_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.servicio
    ADD CONSTRAINT servicio_pkey PRIMARY KEY (id_servicio);


--
-- Name: tamano tamano_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tamano
    ADD CONSTRAINT tamano_pkey PRIMARY KEY (id_tamano);


--
-- Name: tipo_habitacion tipo_habitacion_nombre_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tipo_habitacion
    ADD CONSTRAINT tipo_habitacion_nombre_key UNIQUE (nombre);


--
-- Name: tipo_habitacion tipo_habitacion_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tipo_habitacion
    ADD CONSTRAINT tipo_habitacion_pkey PRIMARY KEY (id_tipo);


--
-- Name: reservacion uq_mascota_horario; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservacion
    ADD CONSTRAINT uq_mascota_horario UNIQUE (fecha, id_horario, id_mascota);


--
-- Name: ocupacion_hotel uq_ocupacion; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ocupacion_hotel
    ADD CONSTRAINT uq_ocupacion UNIQUE (id_tipo, fecha, id_reservacion);


--
-- Name: reservacion uq_reservacion; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservacion
    ADD CONSTRAINT uq_reservacion UNIQUE (fecha, id_servicio, id_horario);


--
-- Name: usuario_login usuario_login_correo_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuario_login
    ADD CONSTRAINT usuario_login_correo_key UNIQUE (correo);


--
-- Name: usuario_login usuario_login_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuario_login
    ADD CONSTRAINT usuario_login_pkey PRIMARY KEY (id_usuario);


--
-- Name: usuario_login fk_dueno; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuario_login
    ADD CONSTRAINT fk_dueno FOREIGN KEY (id_dueno) REFERENCES public.dueno(id_dueno) ON DELETE CASCADE;


--
-- Name: mascota fk_mascota_dueno; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mascota
    ADD CONSTRAINT fk_mascota_dueno FOREIGN KEY (id_dueno) REFERENCES public.dueno(id_dueno);


--
-- Name: mascota fk_mascota_raza; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mascota
    ADD CONSTRAINT fk_mascota_raza FOREIGN KEY (id_raza) REFERENCES public.raza(id_raza);


--
-- Name: ocupacion_hotel fk_oh_reservacion; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ocupacion_hotel
    ADD CONSTRAINT fk_oh_reservacion FOREIGN KEY (id_reservacion) REFERENCES public.reservacion_hotel(id_reservacion);


--
-- Name: ocupacion_hotel fk_oh_tipo; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ocupacion_hotel
    ADD CONSTRAINT fk_oh_tipo FOREIGN KEY (id_tipo) REFERENCES public.tipo_habitacion(id_tipo);


--
-- Name: reservacion fk_res_dueno; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservacion
    ADD CONSTRAINT fk_res_dueno FOREIGN KEY (id_dueno) REFERENCES public.dueno(id_dueno);


--
-- Name: reservacion fk_res_horario; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservacion
    ADD CONSTRAINT fk_res_horario FOREIGN KEY (id_horario) REFERENCES public.horario(id_horario);


--
-- Name: reservacion fk_res_mascota; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservacion
    ADD CONSTRAINT fk_res_mascota FOREIGN KEY (id_mascota) REFERENCES public.mascota(id_mascota);


--
-- Name: reservacion fk_res_servicio; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservacion
    ADD CONSTRAINT fk_res_servicio FOREIGN KEY (id_servicio) REFERENCES public.servicio(id_servicio);


--
-- Name: reservacion_hotel fk_rh_dueno; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservacion_hotel
    ADD CONSTRAINT fk_rh_dueno FOREIGN KEY (id_dueno) REFERENCES public.dueno(id_dueno);


--
-- Name: reservacion_hotel fk_rh_tipo; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservacion_hotel
    ADD CONSTRAINT fk_rh_tipo FOREIGN KEY (id_tipo) REFERENCES public.tipo_habitacion(id_tipo);


--
-- Name: raza raza_id_grupo_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.raza
    ADD CONSTRAINT raza_id_grupo_fkey FOREIGN KEY (id_grupo) REFERENCES public.grupo(id_grupo);


--
-- Name: raza_tamano raza_tamano_id_raza_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.raza_tamano
    ADD CONSTRAINT raza_tamano_id_raza_fkey FOREIGN KEY (id_raza) REFERENCES public.raza(id_raza);


--
-- Name: raza_tamano raza_tamano_id_tamano_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.raza_tamano
    ADD CONSTRAINT raza_tamano_id_tamano_fkey FOREIGN KEY (id_tamano) REFERENCES public.tamano(id_tamano);


--
-- Name: TABLE dueno; Type: ACL; Schema: public; Owner: postgres
--

GRANT ALL ON TABLE public.dueno TO aldo;


--
-- Name: SEQUENCE dueno_id_dueno_seq; Type: ACL; Schema: public; Owner: postgres
--

GRANT ALL ON SEQUENCE public.dueno_id_dueno_seq TO aldo;


--
-- Name: TABLE grupo; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT ON TABLE public.grupo TO aldo;


--
-- Name: TABLE horario; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,INSERT,DELETE ON TABLE public.horario TO aldo;


--
-- Name: SEQUENCE horario_id_horario_seq; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,USAGE ON SEQUENCE public.horario_id_horario_seq TO aldo;


--
-- Name: TABLE mascota; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,INSERT ON TABLE public.mascota TO aldo;


--
-- Name: SEQUENCE mascota_id_mascota_seq; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,USAGE ON SEQUENCE public.mascota_id_mascota_seq TO aldo;


--
-- Name: TABLE ocupacion_hotel; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,INSERT,DELETE ON TABLE public.ocupacion_hotel TO aldo;


--
-- Name: SEQUENCE ocupacion_hotel_id_ocupacion_seq; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,USAGE ON SEQUENCE public.ocupacion_hotel_id_ocupacion_seq TO aldo;


--
-- Name: TABLE raza; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT ON TABLE public.raza TO aldo;


--
-- Name: TABLE raza_tamano; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT ON TABLE public.raza_tamano TO aldo;


--
-- Name: TABLE reservacion; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,INSERT,DELETE ON TABLE public.reservacion TO aldo;


--
-- Name: TABLE reservacion_hotel; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,INSERT,DELETE ON TABLE public.reservacion_hotel TO aldo;


--
-- Name: SEQUENCE reservacion_hotel_id_reservacion_seq; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,USAGE ON SEQUENCE public.reservacion_hotel_id_reservacion_seq TO aldo;


--
-- Name: SEQUENCE reservacion_id_reservacion_seq; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,USAGE ON SEQUENCE public.reservacion_id_reservacion_seq TO aldo;


--
-- Name: TABLE servicio; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,INSERT,DELETE ON TABLE public.servicio TO aldo;


--
-- Name: SEQUENCE servicio_id_servicio_seq; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,USAGE ON SEQUENCE public.servicio_id_servicio_seq TO aldo;


--
-- Name: TABLE tamano; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT ON TABLE public.tamano TO aldo;


--
-- Name: TABLE tipo_habitacion; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,INSERT,DELETE ON TABLE public.tipo_habitacion TO aldo;


--
-- Name: SEQUENCE tipo_habitacion_id_tipo_seq; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,USAGE ON SEQUENCE public.tipo_habitacion_id_tipo_seq TO aldo;


--
-- Name: TABLE usuario_login; Type: ACL; Schema: public; Owner: postgres
--

GRANT ALL ON TABLE public.usuario_login TO aldo;


--
-- Name: SEQUENCE usuario_login_id_usuario_seq; Type: ACL; Schema: public; Owner: postgres
--

GRANT ALL ON SEQUENCE public.usuario_login_id_usuario_seq TO aldo;


--
-- PostgreSQL database dump complete
--

\unrestrict 2wnHSS9VUYkpKVnlsEkhTvi5Pb9Bpr0a0NrG5DPXrJlriUpXTteepGiYkZAArQP

