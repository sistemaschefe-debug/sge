--
-- PostgreSQL database dump
--

\restrict MvRvL3cwwducIWrGSdtTAnJhvWgXp6XMqeVbIDCVK8bHjzHQwCPFEBiis2aqtiR

-- Dumped from database version 11.5 (Debian 11.5-3.pgdg90+1)
-- Dumped by pg_dump version 16.14 (Ubuntu 16.14-0ubuntu0.24.04.1)

-- Started on 2026-07-14 10:56:39 -03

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

--
-- TOC entry 11 (class 2615 OID 88322072)
-- Name: momento_esportivo; Type: SCHEMA; Schema: -; Owner: NAVAMAER
--

CREATE SCHEMA momento_esportivo;


ALTER SCHEMA momento_esportivo OWNER TO "NAVAMAER";

--
-- TOC entry 2049 (class 1255 OID 97538341)
-- Name: atualiza_data_mod(); Type: FUNCTION; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE FUNCTION momento_esportivo.atualiza_data_mod() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
begin
	new.data_mod = NOW();
	return new;
end;
$$;


ALTER FUNCTION momento_esportivo.atualiza_data_mod() OWNER TO "NAVAMAER";

--
-- TOC entry 2028 (class 1259 OID 88322455)
-- Name: id_informativo_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.id_informativo_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.id_informativo_seq OWNER TO "NAVAMAER";

SET default_tablespace = '';

--
-- TOC entry 2021 (class 1259 OID 88322113)
-- Name: calendario; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.calendario (
    id_calendario integer DEFAULT nextval('momento_esportivo.id_informativo_seq'::regclass) NOT NULL,
    data date NOT NULL,
    evento character varying(255) NOT NULL,
    local character varying(255) NOT NULL,
    hora time without time zone NOT NULL,
    obs character varying,
    flag integer DEFAULT 1 NOT NULL
);


ALTER TABLE momento_esportivo.calendario OWNER TO "NAVAMAER";

--
-- TOC entry 8745 (class 0 OID 0)
-- Dependencies: 2021
-- Name: COLUMN calendario.obs; Type: COMMENT; Schema: momento_esportivo; Owner: NAVAMAER
--

COMMENT ON COLUMN momento_esportivo.calendario.obs IS 'Usado para observações das atividades';


--
-- TOC entry 8746 (class 0 OID 0)
-- Dependencies: 2021
-- Name: COLUMN calendario.flag; Type: COMMENT; Schema: momento_esportivo; Owner: NAVAMAER
--

COMMENT ON COLUMN momento_esportivo.calendario.flag IS '1-Eventos
2-Premiações';


--
-- TOC entry 2025 (class 1259 OID 88322438)
-- Name: id_carrossel_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.id_carrossel_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.id_carrossel_seq OWNER TO "NAVAMAER";

--
-- TOC entry 2018 (class 1259 OID 88322079)
-- Name: carrossel; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.carrossel (
    id_carrossel integer DEFAULT nextval('momento_esportivo.id_carrossel_seq'::regclass) NOT NULL,
    imagem_carrossel character varying(255) NOT NULL,
    titulo character varying,
    descricao character varying
);


ALTER TABLE momento_esportivo.carrossel OWNER TO "NAVAMAER";

--
-- TOC entry 2044 (class 1259 OID 103406212)
-- Name: categoria_competicao; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.categoria_competicao (
    id_categoria_competicao integer NOT NULL,
    categoria character varying NOT NULL,
    descricao character varying
);


ALTER TABLE momento_esportivo.categoria_competicao OWNER TO "NAVAMAER";

--
-- TOC entry 2043 (class 1259 OID 103406210)
-- Name: categoria_competicao_id_categoria_competicao_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.categoria_competicao_id_categoria_competicao_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.categoria_competicao_id_categoria_competicao_seq OWNER TO "NAVAMAER";

--
-- TOC entry 8747 (class 0 OID 0)
-- Dependencies: 2043
-- Name: categoria_competicao_id_categoria_competicao_seq; Type: SEQUENCE OWNED BY; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER SEQUENCE momento_esportivo.categoria_competicao_id_categoria_competicao_seq OWNED BY momento_esportivo.categoria_competicao.id_categoria_competicao;


--
-- TOC entry 2026 (class 1259 OID 88322449)
-- Name: id_categoria_foto_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.id_categoria_foto_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.id_categoria_foto_seq OWNER TO "NAVAMAER";

--
-- TOC entry 2019 (class 1259 OID 88322089)
-- Name: categoria_fotos; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.categoria_fotos (
    id_categoria_foto integer DEFAULT nextval('momento_esportivo.id_categoria_foto_seq'::regclass) NOT NULL,
    titulo_categoria_foto character varying(255) NOT NULL
);


ALTER TABLE momento_esportivo.categoria_fotos OWNER TO "NAVAMAER";

--
-- TOC entry 2036 (class 1259 OID 98728032)
-- Name: categoria_informativo; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.categoria_informativo (
    id_cat_info integer NOT NULL,
    categoria character varying NOT NULL,
    observacao character varying
);


ALTER TABLE momento_esportivo.categoria_informativo OWNER TO "NAVAMAER";

--
-- TOC entry 2035 (class 1259 OID 98728030)
-- Name: categoria_informativo_id_cat_info_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.categoria_informativo_id_cat_info_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.categoria_informativo_id_cat_info_seq OWNER TO "NAVAMAER";

--
-- TOC entry 8748 (class 0 OID 0)
-- Dependencies: 2035
-- Name: categoria_informativo_id_cat_info_seq; Type: SEQUENCE OWNED BY; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER SEQUENCE momento_esportivo.categoria_informativo_id_cat_info_seq OWNED BY momento_esportivo.categoria_informativo.id_cat_info;


--
-- TOC entry 2046 (class 1259 OID 103406227)
-- Name: competicao; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.competicao (
    id_competicao integer NOT NULL,
    id_modalidade integer NOT NULL,
    id_categoria_competicao integer NOT NULL,
    nome character varying NOT NULL
);


ALTER TABLE momento_esportivo.competicao OWNER TO "NAVAMAER";

--
-- TOC entry 2045 (class 1259 OID 103406225)
-- Name: competicao_id_competicao_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.competicao_id_competicao_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.competicao_id_competicao_seq OWNER TO "NAVAMAER";

--
-- TOC entry 8749 (class 0 OID 0)
-- Dependencies: 2045
-- Name: competicao_id_competicao_seq; Type: SEQUENCE OWNED BY; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER SEQUENCE momento_esportivo.competicao_id_competicao_seq OWNED BY momento_esportivo.competicao.id_competicao;


--
-- TOC entry 2048 (class 1259 OID 103406251)
-- Name: competicao_participante; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.competicao_participante (
    id_competicao_participante integer NOT NULL,
    id_competicao integer NOT NULL,
    id_equipe integer NOT NULL,
    id_competidor integer,
    resultado character varying,
    colocacao integer,
    medalha integer,
    data_mod timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE momento_esportivo.competicao_participante OWNER TO "NAVAMAER";

--
-- TOC entry 8750 (class 0 OID 0)
-- Dependencies: 2048
-- Name: COLUMN competicao_participante.medalha; Type: COMMENT; Schema: momento_esportivo; Owner: NAVAMAER
--

COMMENT ON COLUMN momento_esportivo.competicao_participante.medalha IS '1 - OURO | 2 - PRATA | 3 - BRONZE | NULL';


--
-- TOC entry 2047 (class 1259 OID 103406249)
-- Name: competicao_participante_id_competicao_participante_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.competicao_participante_id_competicao_participante_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.competicao_participante_id_competicao_participante_seq OWNER TO "NAVAMAER";

--
-- TOC entry 8751 (class 0 OID 0)
-- Dependencies: 2047
-- Name: competicao_participante_id_competicao_participante_seq; Type: SEQUENCE OWNED BY; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER SEQUENCE momento_esportivo.competicao_participante_id_competicao_participante_seq OWNED BY momento_esportivo.competicao_participante.id_competicao_participante;


--
-- TOC entry 2040 (class 1259 OID 103099249)
-- Name: competidor; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.competidor (
    id_competidor integer NOT NULL,
    nome character varying NOT NULL,
    id_equipe integer NOT NULL
);


ALTER TABLE momento_esportivo.competidor OWNER TO "NAVAMAER";

--
-- TOC entry 2039 (class 1259 OID 103099247)
-- Name: competidor_id_competidor_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.competidor_id_competidor_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.competidor_id_competidor_seq OWNER TO "NAVAMAER";

--
-- TOC entry 8752 (class 0 OID 0)
-- Dependencies: 2039
-- Name: competidor_id_competidor_seq; Type: SEQUENCE OWNED BY; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER SEQUENCE momento_esportivo.competidor_id_competidor_seq OWNED BY momento_esportivo.competidor.id_competidor;


--
-- TOC entry 2032 (class 1259 OID 95313861)
-- Name: equipes; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.equipes (
    id_equipe integer NOT NULL,
    equipe character varying NOT NULL,
    ouro integer DEFAULT 0 NOT NULL,
    prata integer DEFAULT 0 NOT NULL,
    bronze integer DEFAULT 0 NOT NULL
);


ALTER TABLE momento_esportivo.equipes OWNER TO "NAVAMAER";

--
-- TOC entry 2027 (class 1259 OID 88322452)
-- Name: id_foto_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.id_foto_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.id_foto_seq OWNER TO "NAVAMAER";

--
-- TOC entry 2020 (class 1259 OID 88322097)
-- Name: fotos; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.fotos (
    id_foto integer DEFAULT nextval('momento_esportivo.id_foto_seq'::regclass) NOT NULL,
    cod_categoria_foto integer NOT NULL,
    foto character varying(255) NOT NULL,
    titulo character varying(255) NOT NULL
);


ALTER TABLE momento_esportivo.fotos OWNER TO "NAVAMAER";

--
-- TOC entry 2029 (class 1259 OID 88322458)
-- Name: id_momento_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.id_momento_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.id_momento_seq OWNER TO "NAVAMAER";

--
-- TOC entry 2030 (class 1259 OID 88322461)
-- Name: id_sobre_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.id_sobre_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.id_sobre_seq OWNER TO "NAVAMAER";

--
-- TOC entry 2024 (class 1259 OID 88322430)
-- Name: id_usuario_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.id_usuario_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.id_usuario_seq OWNER TO "NAVAMAER";

--
-- TOC entry 2038 (class 1259 OID 98728043)
-- Name: informativo; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.informativo (
    id_info integer NOT NULL,
    titulo character varying NOT NULL,
    descricao character varying,
    id_cat_info integer NOT NULL
);


ALTER TABLE momento_esportivo.informativo OWNER TO "NAVAMAER";

--
-- TOC entry 2037 (class 1259 OID 98728041)
-- Name: informativo_id_info_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.informativo_id_info_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.informativo_id_info_seq OWNER TO "NAVAMAER";

--
-- TOC entry 8753 (class 0 OID 0)
-- Dependencies: 2037
-- Name: informativo_id_info_seq; Type: SEQUENCE OWNED BY; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER SEQUENCE momento_esportivo.informativo_id_info_seq OWNED BY momento_esportivo.informativo.id_info;


--
-- TOC entry 2034 (class 1259 OID 98432979)
-- Name: mapas; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.mapas (
    id_mapa integer NOT NULL,
    mapa character varying NOT NULL,
    titulo character varying NOT NULL
);


ALTER TABLE momento_esportivo.mapas OWNER TO "NAVAMAER";

--
-- TOC entry 2033 (class 1259 OID 98432977)
-- Name: mapas_id_mapa_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.mapas_id_mapa_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.mapas_id_mapa_seq OWNER TO "NAVAMAER";

--
-- TOC entry 8754 (class 0 OID 0)
-- Dependencies: 2033
-- Name: mapas_id_mapa_seq; Type: SEQUENCE OWNED BY; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER SEQUENCE momento_esportivo.mapas_id_mapa_seq OWNED BY momento_esportivo.mapas.id_mapa;


--
-- TOC entry 2042 (class 1259 OID 103406200)
-- Name: modalidade; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.modalidade (
    id_modalidade integer NOT NULL,
    nome character varying NOT NULL,
    tipo_disputa integer NOT NULL
);


ALTER TABLE momento_esportivo.modalidade OWNER TO "NAVAMAER";

--
-- TOC entry 8755 (class 0 OID 0)
-- Dependencies: 2042
-- Name: COLUMN modalidade.tipo_disputa; Type: COMMENT; Schema: momento_esportivo; Owner: NAVAMAER
--

COMMENT ON COLUMN momento_esportivo.modalidade.tipo_disputa IS '1 - INDIVIDUAL_CLASSIFICATORIA
2 - INDIVIDUAL_CONFRONTO
3 - EQUIPE_CONFRONTO';


--
-- TOC entry 2041 (class 1259 OID 103406198)
-- Name: modalidade_id_modalidade_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.modalidade_id_modalidade_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.modalidade_id_modalidade_seq OWNER TO "NAVAMAER";

--
-- TOC entry 8756 (class 0 OID 0)
-- Dependencies: 2041
-- Name: modalidade_id_modalidade_seq; Type: SEQUENCE OWNED BY; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER SEQUENCE momento_esportivo.modalidade_id_modalidade_seq OWNED BY momento_esportivo.modalidade.id_modalidade;


--
-- TOC entry 2031 (class 1259 OID 95313859)
-- Name: quadro_medalha_id_quadro_medalha_seq; Type: SEQUENCE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE SEQUENCE momento_esportivo.quadro_medalha_id_quadro_medalha_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE momento_esportivo.quadro_medalha_id_quadro_medalha_seq OWNER TO "NAVAMAER";

--
-- TOC entry 8757 (class 0 OID 0)
-- Dependencies: 2031
-- Name: quadro_medalha_id_quadro_medalha_seq; Type: SEQUENCE OWNED BY; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER SEQUENCE momento_esportivo.quadro_medalha_id_quadro_medalha_seq OWNED BY momento_esportivo.equipes.id_equipe;


--
-- TOC entry 2022 (class 1259 OID 88322132)
-- Name: sobre; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.sobre (
    id_sobre integer DEFAULT nextval('momento_esportivo.id_sobre_seq'::regclass) NOT NULL,
    sobre character varying NOT NULL,
    logo character varying(255) NOT NULL
);


ALTER TABLE momento_esportivo.sobre OWNER TO "NAVAMAER";

--
-- TOC entry 2023 (class 1259 OID 88322146)
-- Name: usuarios; Type: TABLE; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TABLE momento_esportivo.usuarios (
    id_usuario integer DEFAULT nextval('momento_esportivo.id_usuario_seq'::regclass) NOT NULL,
    nome character varying(200) NOT NULL,
    usuario character varying(255) NOT NULL,
    senha character varying(40) NOT NULL,
    perfil integer NOT NULL
);


ALTER TABLE momento_esportivo.usuarios OWNER TO "NAVAMAER";

--
-- TOC entry 8758 (class 0 OID 0)
-- Dependencies: 2023
-- Name: COLUMN usuarios.perfil; Type: COMMENT; Schema: momento_esportivo; Owner: NAVAMAER
--

COMMENT ON COLUMN momento_esportivo.usuarios.perfil IS 'Controla o perfil do usuário:
1 - Super: pode fazer tudo;
2- ComSoc: pode editar fotos, logos e descrições da página principal e galeira de fotos e editar o Calendário de atividades;
3-SEF: operador do sistema com capacidade de cadastrar competições e informar seu resultado';


--
-- TOC entry 8274 (class 2604 OID 103406215)
-- Name: categoria_competicao id_categoria_competicao; Type: DEFAULT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.categoria_competicao ALTER COLUMN id_categoria_competicao SET DEFAULT nextval('momento_esportivo.categoria_competicao_id_categoria_competicao_seq'::regclass);


--
-- TOC entry 8270 (class 2604 OID 98728035)
-- Name: categoria_informativo id_cat_info; Type: DEFAULT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.categoria_informativo ALTER COLUMN id_cat_info SET DEFAULT nextval('momento_esportivo.categoria_informativo_id_cat_info_seq'::regclass);


--
-- TOC entry 8275 (class 2604 OID 103406230)
-- Name: competicao id_competicao; Type: DEFAULT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competicao ALTER COLUMN id_competicao SET DEFAULT nextval('momento_esportivo.competicao_id_competicao_seq'::regclass);


--
-- TOC entry 8276 (class 2604 OID 103406254)
-- Name: competicao_participante id_competicao_participante; Type: DEFAULT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competicao_participante ALTER COLUMN id_competicao_participante SET DEFAULT nextval('momento_esportivo.competicao_participante_id_competicao_participante_seq'::regclass);


--
-- TOC entry 8272 (class 2604 OID 103099252)
-- Name: competidor id_competidor; Type: DEFAULT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competidor ALTER COLUMN id_competidor SET DEFAULT nextval('momento_esportivo.competidor_id_competidor_seq'::regclass);


--
-- TOC entry 8265 (class 2604 OID 95313864)
-- Name: equipes id_equipe; Type: DEFAULT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.equipes ALTER COLUMN id_equipe SET DEFAULT nextval('momento_esportivo.quadro_medalha_id_quadro_medalha_seq'::regclass);


--
-- TOC entry 8271 (class 2604 OID 98728046)
-- Name: informativo id_info; Type: DEFAULT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.informativo ALTER COLUMN id_info SET DEFAULT nextval('momento_esportivo.informativo_id_info_seq'::regclass);


--
-- TOC entry 8269 (class 2604 OID 98432982)
-- Name: mapas id_mapa; Type: DEFAULT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.mapas ALTER COLUMN id_mapa SET DEFAULT nextval('momento_esportivo.mapas_id_mapa_seq'::regclass);


--
-- TOC entry 8273 (class 2604 OID 103406203)
-- Name: modalidade id_modalidade; Type: DEFAULT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.modalidade ALTER COLUMN id_modalidade SET DEFAULT nextval('momento_esportivo.modalidade_id_modalidade_seq'::regclass);


--
-- TOC entry 8712 (class 0 OID 88322113)
-- Dependencies: 2021
-- Data for Name: calendario; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.calendario (id_calendario, data, evento, local, hora, obs, flag) FROM stdin;
\.


--
-- TOC entry 8709 (class 0 OID 88322079)
-- Dependencies: 2018
-- Data for Name: carrossel; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.carrossel (id_carrossel, imagem_carrossel, titulo, descricao) FROM stdin;
6	imagens/carrossel/1TiroPM240271379.jpeg	Tiro Arma Longa	Vencedor Cadete SILVA
7	imagens/carrossel/Volei2402726108.jpeg	Prova de Volei	Ocorreu no Ginásio XPTO
5	imagens/carrossel/Atl_04454557.JPG	Prova de Salto	realizada no dia XX
\.


--
-- TOC entry 8735 (class 0 OID 103406212)
-- Dependencies: 2044
-- Data for Name: categoria_competicao; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.categoria_competicao (id_categoria_competicao, categoria, descricao) FROM stdin;
\.


--
-- TOC entry 8710 (class 0 OID 88322089)
-- Dependencies: 2019
-- Data for Name: categoria_fotos; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.categoria_fotos (id_categoria_foto, titulo_categoria_foto) FROM stdin;
1	Corrida
2	Natação
3	Equitação
4	Cerimônia de Abertura
\.


--
-- TOC entry 8727 (class 0 OID 98728032)
-- Dependencies: 2036
-- Data for Name: categoria_informativo; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.categoria_informativo (id_cat_info, categoria, observacao) FROM stdin;
\.


--
-- TOC entry 8737 (class 0 OID 103406227)
-- Dependencies: 2046
-- Data for Name: competicao; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.competicao (id_competicao, id_modalidade, id_categoria_competicao, nome) FROM stdin;
\.


--
-- TOC entry 8739 (class 0 OID 103406251)
-- Dependencies: 2048
-- Data for Name: competicao_participante; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.competicao_participante (id_competicao_participante, id_competicao, id_equipe, id_competidor, resultado, colocacao, medalha, data_mod) FROM stdin;
\.


--
-- TOC entry 8731 (class 0 OID 103099249)
-- Dependencies: 2040
-- Data for Name: competidor; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.competidor (id_competidor, nome, id_equipe) FROM stdin;
\.


--
-- TOC entry 8723 (class 0 OID 95313861)
-- Dependencies: 2032
-- Data for Name: equipes; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.equipes (id_equipe, equipe, ouro, prata, bronze) FROM stdin;
1	AMAN	0	0	0
2	AFA	0	0	0
3	EN	0	0	0
\.


--
-- TOC entry 8711 (class 0 OID 88322097)
-- Dependencies: 2020
-- Data for Name: fotos; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.fotos (id_foto, cod_categoria_foto, foto, titulo) FROM stdin;
3	1	imagens/galeria/1PentMil2502.jpeg	PentMil
4	1	imagens/galeria/Esgrima_2.jpg	Esgrima
\.


--
-- TOC entry 8729 (class 0 OID 98728043)
-- Dependencies: 2038
-- Data for Name: informativo; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.informativo (id_info, titulo, descricao, id_cat_info) FROM stdin;
\.


--
-- TOC entry 8725 (class 0 OID 98432979)
-- Dependencies: 2034
-- Data for Name: mapas; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.mapas (id_mapa, mapa, titulo) FROM stdin;
6	imagens/mapas/WhatsApp_Image_2026-04-29_at_15_25_02_1778607989.jpg	Mapa da Seção de Educação Física
4	../imagens/mapas/WhatsApp_Image_2026-04-29_at_15_25_03_1778607970.jpg	Mapa Principal da Academia Militar das Agulhas Negras
\.


--
-- TOC entry 8733 (class 0 OID 103406200)
-- Dependencies: 2042
-- Data for Name: modalidade; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.modalidade (id_modalidade, nome, tipo_disputa) FROM stdin;
\.


--
-- TOC entry 8713 (class 0 OID 88322132)
-- Dependencies: 2022
-- Data for Name: sobre; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.sobre (id_sobre, sobre, logo) FROM stdin;
1	<p>TEXTO ALUSIVO A NAVAMAER LVIII A SER CRIADO PELA COMSOC</p>	imagens/inicial/logo.png
\.


--
-- TOC entry 8714 (class 0 OID 88322146)
-- Dependencies: 2023
-- Data for Name: usuarios; Type: TABLE DATA; Schema: momento_esportivo; Owner: NAVAMAER
--

COPY momento_esportivo.usuarios (id_usuario, nome, usuario, senha, perfil) FROM stdin;
1	Administrador	super	1eb77f67aa2d695fd37286d10cb4cefa1f3c2a11	1
\.


--
-- TOC entry 8759 (class 0 OID 0)
-- Dependencies: 2043
-- Name: categoria_competicao_id_categoria_competicao_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.categoria_competicao_id_categoria_competicao_seq', 5, true);


--
-- TOC entry 8760 (class 0 OID 0)
-- Dependencies: 2035
-- Name: categoria_informativo_id_cat_info_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.categoria_informativo_id_cat_info_seq', 10, true);


--
-- TOC entry 8761 (class 0 OID 0)
-- Dependencies: 2045
-- Name: competicao_id_competicao_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.competicao_id_competicao_seq', 9, true);


--
-- TOC entry 8762 (class 0 OID 0)
-- Dependencies: 2047
-- Name: competicao_participante_id_competicao_participante_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.competicao_participante_id_competicao_participante_seq', 25, true);


--
-- TOC entry 8763 (class 0 OID 0)
-- Dependencies: 2039
-- Name: competidor_id_competidor_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.competidor_id_competidor_seq', 4, true);


--
-- TOC entry 8764 (class 0 OID 0)
-- Dependencies: 2025
-- Name: id_carrossel_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.id_carrossel_seq', 9, true);


--
-- TOC entry 8765 (class 0 OID 0)
-- Dependencies: 2026
-- Name: id_categoria_foto_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.id_categoria_foto_seq', 4, true);


--
-- TOC entry 8766 (class 0 OID 0)
-- Dependencies: 2027
-- Name: id_foto_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.id_foto_seq', 10, true);


--
-- TOC entry 8767 (class 0 OID 0)
-- Dependencies: 2028
-- Name: id_informativo_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.id_informativo_seq', 14, true);


--
-- TOC entry 8768 (class 0 OID 0)
-- Dependencies: 2029
-- Name: id_momento_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.id_momento_seq', 32, true);


--
-- TOC entry 8769 (class 0 OID 0)
-- Dependencies: 2030
-- Name: id_sobre_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.id_sobre_seq', 1, true);


--
-- TOC entry 8770 (class 0 OID 0)
-- Dependencies: 2024
-- Name: id_usuario_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.id_usuario_seq', 5, true);


--
-- TOC entry 8771 (class 0 OID 0)
-- Dependencies: 2037
-- Name: informativo_id_info_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.informativo_id_info_seq', 2, true);


--
-- TOC entry 8772 (class 0 OID 0)
-- Dependencies: 2033
-- Name: mapas_id_mapa_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.mapas_id_mapa_seq', 6, true);


--
-- TOC entry 8773 (class 0 OID 0)
-- Dependencies: 2041
-- Name: modalidade_id_modalidade_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.modalidade_id_modalidade_seq', 9, true);


--
-- TOC entry 8774 (class 0 OID 0)
-- Dependencies: 2031
-- Name: quadro_medalha_id_quadro_medalha_seq; Type: SEQUENCE SET; Schema: momento_esportivo; Owner: NAVAMAER
--

SELECT pg_catalog.setval('momento_esportivo.quadro_medalha_id_quadro_medalha_seq', 5, true);


--
-- TOC entry 8279 (class 2606 OID 88322083)
-- Name: carrossel carrossel_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.carrossel
    ADD CONSTRAINT carrossel_pk PRIMARY KEY (id_carrossel);


--
-- TOC entry 8307 (class 2606 OID 103406220)
-- Name: categoria_competicao categoria_competicao_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.categoria_competicao
    ADD CONSTRAINT categoria_competicao_pk PRIMARY KEY (id_categoria_competicao);


--
-- TOC entry 8281 (class 2606 OID 88322093)
-- Name: categoria_fotos categoria_fotos_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.categoria_fotos
    ADD CONSTRAINT categoria_fotos_pk PRIMARY KEY (id_categoria_foto);


--
-- TOC entry 8297 (class 2606 OID 98728040)
-- Name: categoria_informativo categoria_informativo_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.categoria_informativo
    ADD CONSTRAINT categoria_informativo_pk PRIMARY KEY (id_cat_info);


--
-- TOC entry 8311 (class 2606 OID 103406259)
-- Name: competicao_participante competicao_participante_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competicao_participante
    ADD CONSTRAINT competicao_participante_pk PRIMARY KEY (id_competicao_participante);


--
-- TOC entry 8309 (class 2606 OID 103406233)
-- Name: competicao competicao_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competicao
    ADD CONSTRAINT competicao_pk PRIMARY KEY (id_competicao);


--
-- TOC entry 8301 (class 2606 OID 103099257)
-- Name: competidor competidor_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competidor
    ADD CONSTRAINT competidor_pk PRIMARY KEY (id_competidor);


--
-- TOC entry 8303 (class 2606 OID 103099259)
-- Name: competidor competidor_unique; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competidor
    ADD CONSTRAINT competidor_unique UNIQUE (id_equipe);


--
-- TOC entry 8283 (class 2606 OID 88322104)
-- Name: fotos fotos_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.fotos
    ADD CONSTRAINT fotos_pk PRIMARY KEY (id_foto);


--
-- TOC entry 8299 (class 2606 OID 98728051)
-- Name: informativo info_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.informativo
    ADD CONSTRAINT info_pk PRIMARY KEY (id_info);


--
-- TOC entry 8285 (class 2606 OID 88322120)
-- Name: calendario informativo_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.calendario
    ADD CONSTRAINT informativo_pk PRIMARY KEY (id_calendario);


--
-- TOC entry 8295 (class 2606 OID 98432987)
-- Name: mapas mapas_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.mapas
    ADD CONSTRAINT mapas_pk PRIMARY KEY (id_mapa);


--
-- TOC entry 8305 (class 2606 OID 103406208)
-- Name: modalidade modalidade_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.modalidade
    ADD CONSTRAINT modalidade_pk PRIMARY KEY (id_modalidade);


--
-- TOC entry 8293 (class 2606 OID 95313872)
-- Name: equipes quadro_medalha_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.equipes
    ADD CONSTRAINT quadro_medalha_pk PRIMARY KEY (id_equipe);


--
-- TOC entry 8287 (class 2606 OID 88322139)
-- Name: sobre sobre_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.sobre
    ADD CONSTRAINT sobre_pk PRIMARY KEY (id_sobre);


--
-- TOC entry 8313 (class 2606 OID 105581156)
-- Name: competicao_participante uk_competicao_competidor; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competicao_participante
    ADD CONSTRAINT uk_competicao_competidor UNIQUE (id_competicao, id_competidor);


--
-- TOC entry 8315 (class 2606 OID 105581158)
-- Name: competicao_participante uk_competicao_equipe; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competicao_participante
    ADD CONSTRAINT uk_competicao_equipe UNIQUE (id_competicao, id_equipe);


--
-- TOC entry 8289 (class 2606 OID 88322150)
-- Name: usuarios usuarios_pk; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.usuarios
    ADD CONSTRAINT usuarios_pk PRIMARY KEY (id_usuario);


--
-- TOC entry 8291 (class 2606 OID 88322155)
-- Name: usuarios usuarios_unique; Type: CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.usuarios
    ADD CONSTRAINT usuarios_unique UNIQUE (usuario);


--
-- TOC entry 8324 (class 2620 OID 103406321)
-- Name: competicao_participante atualiza_data_mod; Type: TRIGGER; Schema: momento_esportivo; Owner: NAVAMAER
--

CREATE TRIGGER atualiza_data_mod BEFORE INSERT OR UPDATE ON momento_esportivo.competicao_participante FOR EACH ROW EXECUTE PROCEDURE momento_esportivo.atualiza_data_mod();


--
-- TOC entry 8319 (class 2606 OID 103406239)
-- Name: competicao competicao_categoria_competicao_fk; Type: FK CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competicao
    ADD CONSTRAINT competicao_categoria_competicao_fk FOREIGN KEY (id_categoria_competicao) REFERENCES momento_esportivo.categoria_competicao(id_categoria_competicao) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- TOC entry 8320 (class 2606 OID 103406234)
-- Name: competicao competicao_modalidade_fk; Type: FK CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competicao
    ADD CONSTRAINT competicao_modalidade_fk FOREIGN KEY (id_modalidade) REFERENCES momento_esportivo.modalidade(id_modalidade) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- TOC entry 8321 (class 2606 OID 103406270)
-- Name: competicao_participante competicao_participante_competicao_fk; Type: FK CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competicao_participante
    ADD CONSTRAINT competicao_participante_competicao_fk FOREIGN KEY (id_competicao) REFERENCES momento_esportivo.competicao(id_competicao) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 8322 (class 2606 OID 103406260)
-- Name: competicao_participante competicao_participante_competidor_fk; Type: FK CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competicao_participante
    ADD CONSTRAINT competicao_participante_competidor_fk FOREIGN KEY (id_competidor) REFERENCES momento_esportivo.competidor(id_competidor) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 8323 (class 2606 OID 103406265)
-- Name: competicao_participante competicao_participante_equipes_fk; Type: FK CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competicao_participante
    ADD CONSTRAINT competicao_participante_equipes_fk FOREIGN KEY (id_equipe) REFERENCES momento_esportivo.equipes(id_equipe) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 8318 (class 2606 OID 103099260)
-- Name: competidor competidor_equipes_fk; Type: FK CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.competidor
    ADD CONSTRAINT competidor_equipes_fk FOREIGN KEY (id_equipe) REFERENCES momento_esportivo.equipes(id_equipe) ON DELETE CASCADE;


--
-- TOC entry 8316 (class 2606 OID 88322166)
-- Name: fotos fotos_categoria_fotos_fk; Type: FK CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.fotos
    ADD CONSTRAINT fotos_categoria_fotos_fk FOREIGN KEY (cod_categoria_foto) REFERENCES momento_esportivo.categoria_fotos(id_categoria_foto) ON DELETE SET NULL DEFERRABLE INITIALLY DEFERRED;


--
-- TOC entry 8317 (class 2606 OID 98728052)
-- Name: informativo informativo_categoria_informativo_fk; Type: FK CONSTRAINT; Schema: momento_esportivo; Owner: NAVAMAER
--

ALTER TABLE ONLY momento_esportivo.informativo
    ADD CONSTRAINT informativo_categoria_informativo_fk FOREIGN KEY (id_cat_info) REFERENCES momento_esportivo.categoria_informativo(id_cat_info);


-- Completed on 2026-07-14 10:57:09 -03

--
-- PostgreSQL database dump complete
--

\unrestrict MvRvL3cwwducIWrGSdtTAnJhvWgXp6XMqeVbIDCVK8bHjzHQwCPFEBiis2aqtiR

