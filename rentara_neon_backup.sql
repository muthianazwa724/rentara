--
-- PostgreSQL database dump
--

\restrict zmUJ28iKHJ2PEzfrpvqQnZvmEI5jqz5Sw6GNUh5jhXBQ48ceJI8nM3cYVdaN7VM

-- Dumped from database version 18.7 (fc890652)
-- Dumped by pg_dump version 18.6

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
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
-- Name: cache; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration integer NOT NULL
);
ALTER TABLE ONLY public.cache ALTER COLUMN key SET (pg_attver=29056752);
ALTER TABLE ONLY public.cache ALTER COLUMN value SET (pg_attver=29056752);
ALTER TABLE ONLY public.cache ALTER COLUMN expiration SET (pg_attver=29056752);


ALTER TABLE public.cache OWNER TO neondb_owner;

--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration integer NOT NULL
);
ALTER TABLE ONLY public.cache_locks ALTER COLUMN key SET (pg_attver=29074456);
ALTER TABLE ONLY public.cache_locks ALTER COLUMN owner SET (pg_attver=29074456);
ALTER TABLE ONLY public.cache_locks ALTER COLUMN expiration SET (pg_attver=29074456);


ALTER TABLE public.cache_locks OWNER TO neondb_owner;

--
-- Name: categories; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.categories (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    slug character varying(255) NOT NULL,
    description text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);
ALTER TABLE ONLY public.categories ALTER COLUMN id SET (pg_attver=29204256);
ALTER TABLE ONLY public.categories ALTER COLUMN name SET (pg_attver=29204256);
ALTER TABLE ONLY public.categories ALTER COLUMN slug SET (pg_attver=29204256);
ALTER TABLE ONLY public.categories ALTER COLUMN description SET (pg_attver=29204256);
ALTER TABLE ONLY public.categories ALTER COLUMN created_at SET (pg_attver=29204256);
ALTER TABLE ONLY public.categories ALTER COLUMN updated_at SET (pg_attver=29204256);


ALTER TABLE public.categories OWNER TO neondb_owner;

--
-- Name: categories_id_seq; Type: SEQUENCE; Schema: public; Owner: neondb_owner
--

CREATE SEQUENCE public.categories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.categories_id_seq OWNER TO neondb_owner;

--
-- Name: categories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: neondb_owner
--

ALTER SEQUENCE public.categories_id_seq OWNED BY public.categories.id;


--
-- Name: cs_faqs; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.cs_faqs (
    id bigint NOT NULL,
    category character varying(255) NOT NULL,
    question character varying(255) NOT NULL,
    answer text NOT NULL,
    keywords character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);
ALTER TABLE ONLY public.cs_faqs ALTER COLUMN id SET (pg_attver=29463824);
ALTER TABLE ONLY public.cs_faqs ALTER COLUMN category SET (pg_attver=29463824);
ALTER TABLE ONLY public.cs_faqs ALTER COLUMN question SET (pg_attver=29463824);
ALTER TABLE ONLY public.cs_faqs ALTER COLUMN answer SET (pg_attver=29463824);
ALTER TABLE ONLY public.cs_faqs ALTER COLUMN keywords SET (pg_attver=29463824);
ALTER TABLE ONLY public.cs_faqs ALTER COLUMN created_at SET (pg_attver=29463824);
ALTER TABLE ONLY public.cs_faqs ALTER COLUMN updated_at SET (pg_attver=29463824);


ALTER TABLE public.cs_faqs OWNER TO neondb_owner;

--
-- Name: cs_faqs_id_seq; Type: SEQUENCE; Schema: public; Owner: neondb_owner
--

CREATE SEQUENCE public.cs_faqs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.cs_faqs_id_seq OWNER TO neondb_owner;

--
-- Name: cs_faqs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: neondb_owner
--

ALTER SEQUENCE public.cs_faqs_id_seq OWNED BY public.cs_faqs.id;


--
-- Name: events; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.events (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    discount_percent integer NOT NULL,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);
ALTER TABLE ONLY public.events ALTER COLUMN id SET (pg_attver=29336056);
ALTER TABLE ONLY public.events ALTER COLUMN name SET (pg_attver=29336056);
ALTER TABLE ONLY public.events ALTER COLUMN discount_percent SET (pg_attver=29336056);
ALTER TABLE ONLY public.events ALTER COLUMN is_active SET (pg_attver=29336056);
ALTER TABLE ONLY public.events ALTER COLUMN created_at SET (pg_attver=29336056);
ALTER TABLE ONLY public.events ALTER COLUMN updated_at SET (pg_attver=29336056);


ALTER TABLE public.events OWNER TO neondb_owner;

--
-- Name: events_id_seq; Type: SEQUENCE; Schema: public; Owner: neondb_owner
--

CREATE SEQUENCE public.events_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.events_id_seq OWNER TO neondb_owner;

--
-- Name: events_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: neondb_owner
--

ALTER SEQUENCE public.events_id_seq OWNED BY public.events.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);
ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET (pg_attver=29152392);
ALTER TABLE ONLY public.failed_jobs ALTER COLUMN uuid SET (pg_attver=29152392);
ALTER TABLE ONLY public.failed_jobs ALTER COLUMN connection SET (pg_attver=29152392);
ALTER TABLE ONLY public.failed_jobs ALTER COLUMN queue SET (pg_attver=29152392);
ALTER TABLE ONLY public.failed_jobs ALTER COLUMN payload SET (pg_attver=29152392);
ALTER TABLE ONLY public.failed_jobs ALTER COLUMN exception SET (pg_attver=29152392);
ALTER TABLE ONLY public.failed_jobs ALTER COLUMN failed_at SET (pg_attver=29152392);


ALTER TABLE public.failed_jobs OWNER TO neondb_owner;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: neondb_owner
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.failed_jobs_id_seq OWNER TO neondb_owner;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: neondb_owner
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: items; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.items (
    id bigint NOT NULL,
    category_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    description text,
    image character varying(255),
    price_per_day integer NOT NULL,
    deposit integer NOT NULL,
    status character varying(255) DEFAULT 'tersedia'::character varying NOT NULL,
    rent_count integer DEFAULT 0 NOT NULL,
    qr_code character varying(255),
    is_student_special boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    user_id bigint,
    latitude numeric(10,7) DEFAULT '-0.914472'::numeric NOT NULL,
    longitude numeric(10,7) DEFAULT 100.458222 NOT NULL,
    stock integer DEFAULT 1 NOT NULL,
    promotion_status character varying(255) DEFAULT 'none'::character varying NOT NULL,
    promotion_proof character varying(255),
    promoted_until timestamp(0) without time zone
);
ALTER TABLE ONLY public.items ALTER COLUMN id SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN category_id SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN name SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN description SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN image SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN price_per_day SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN deposit SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN status SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN rent_count SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN qr_code SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN is_student_special SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN created_at SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN updated_at SET (pg_attver=29231736);
ALTER TABLE ONLY public.items ALTER COLUMN user_id SET (pg_attver=29325456);
ALTER TABLE ONLY public.items ALTER COLUMN latitude SET (pg_attver=29394272);
ALTER TABLE ONLY public.items ALTER COLUMN longitude SET (pg_attver=29396832);
ALTER TABLE ONLY public.items ALTER COLUMN stock SET (pg_attver=29400248);
ALTER TABLE ONLY public.items ALTER COLUMN promotion_status SET (pg_attver=29483984);
ALTER TABLE ONLY public.items ALTER COLUMN promotion_proof SET (pg_attver=29486640);
ALTER TABLE ONLY public.items ALTER COLUMN promoted_until SET (pg_attver=29487096);


ALTER TABLE public.items OWNER TO neondb_owner;

--
-- Name: items_id_seq; Type: SEQUENCE; Schema: public; Owner: neondb_owner
--

CREATE SEQUENCE public.items_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.items_id_seq OWNER TO neondb_owner;

--
-- Name: items_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: neondb_owner
--

ALTER SEQUENCE public.items_id_seq OWNED BY public.items.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);
ALTER TABLE ONLY public.job_batches ALTER COLUMN id SET (pg_attver=29123320);
ALTER TABLE ONLY public.job_batches ALTER COLUMN name SET (pg_attver=29123320);
ALTER TABLE ONLY public.job_batches ALTER COLUMN total_jobs SET (pg_attver=29123320);
ALTER TABLE ONLY public.job_batches ALTER COLUMN pending_jobs SET (pg_attver=29123320);
ALTER TABLE ONLY public.job_batches ALTER COLUMN failed_jobs SET (pg_attver=29123320);
ALTER TABLE ONLY public.job_batches ALTER COLUMN failed_job_ids SET (pg_attver=29123320);
ALTER TABLE ONLY public.job_batches ALTER COLUMN options SET (pg_attver=29123320);
ALTER TABLE ONLY public.job_batches ALTER COLUMN cancelled_at SET (pg_attver=29123320);
ALTER TABLE ONLY public.job_batches ALTER COLUMN created_at SET (pg_attver=29123320);
ALTER TABLE ONLY public.job_batches ALTER COLUMN finished_at SET (pg_attver=29123320);


ALTER TABLE public.job_batches OWNER TO neondb_owner;

--
-- Name: jobs; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);
ALTER TABLE ONLY public.jobs ALTER COLUMN id SET (pg_attver=29099448);
ALTER TABLE ONLY public.jobs ALTER COLUMN queue SET (pg_attver=29099448);
ALTER TABLE ONLY public.jobs ALTER COLUMN payload SET (pg_attver=29099448);
ALTER TABLE ONLY public.jobs ALTER COLUMN attempts SET (pg_attver=29099448);
ALTER TABLE ONLY public.jobs ALTER COLUMN reserved_at SET (pg_attver=29099448);
ALTER TABLE ONLY public.jobs ALTER COLUMN available_at SET (pg_attver=29099448);
ALTER TABLE ONLY public.jobs ALTER COLUMN created_at SET (pg_attver=29099448);


ALTER TABLE public.jobs OWNER TO neondb_owner;

--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: neondb_owner
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.jobs_id_seq OWNER TO neondb_owner;

--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: neondb_owner
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: loans; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.loans (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    item_id bigint NOT NULL,
    start_date date NOT NULL,
    end_date date NOT NULL,
    delivery_method character varying(255) NOT NULL,
    delivery_address text,
    contract_agreed boolean DEFAULT false NOT NULL,
    base_price integer NOT NULL,
    discount_amount integer DEFAULT 0 NOT NULL,
    deposit_amount integer NOT NULL,
    shipping_cost integer DEFAULT 0 NOT NULL,
    total_price integer NOT NULL,
    dp_amount integer DEFAULT 0 NOT NULL,
    fine_amount integer DEFAULT 0 NOT NULL,
    status character varying(255) DEFAULT 'menunggu_persetujuan'::character varying NOT NULL,
    rejection_reason text,
    photo_before character varying(255),
    photo_after character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    event_id bigint,
    distance_km numeric(8,2) DEFAULT '0'::numeric NOT NULL,
    payment_method character varying(255) DEFAULT 'qris'::character varying NOT NULL,
    payment_proof character varying(255),
    quantity integer DEFAULT 1 NOT NULL
);
ALTER TABLE ONLY public.loans ALTER COLUMN id SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN user_id SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN item_id SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN start_date SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN end_date SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN delivery_method SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN delivery_address SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN contract_agreed SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN base_price SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN discount_amount SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN deposit_amount SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN shipping_cost SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN total_price SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN dp_amount SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN fine_amount SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN status SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN rejection_reason SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN photo_before SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN photo_after SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN created_at SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN updated_at SET (pg_attver=29275256);
ALTER TABLE ONLY public.loans ALTER COLUMN event_id SET (pg_attver=29350160);
ALTER TABLE ONLY public.loans ALTER COLUMN distance_km SET (pg_attver=29361536);
ALTER TABLE ONLY public.loans ALTER COLUMN payment_method SET (pg_attver=29361536);
ALTER TABLE ONLY public.loans ALTER COLUMN payment_proof SET (pg_attver=29361536);
ALTER TABLE ONLY public.loans ALTER COLUMN quantity SET (pg_attver=29402424);


ALTER TABLE public.loans OWNER TO neondb_owner;

--
-- Name: loans_id_seq; Type: SEQUENCE; Schema: public; Owner: neondb_owner
--

CREATE SEQUENCE public.loans_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.loans_id_seq OWNER TO neondb_owner;

--
-- Name: loans_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: neondb_owner
--

ALTER SEQUENCE public.loans_id_seq OWNED BY public.loans.id;


--
-- Name: messages; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.messages (
    id bigint NOT NULL,
    sender_id bigint NOT NULL,
    receiver_id bigint NOT NULL,
    item_id bigint,
    is_cs boolean DEFAULT false NOT NULL,
    message text NOT NULL,
    is_read boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);
ALTER TABLE ONLY public.messages ALTER COLUMN id SET (pg_attver=29412864);
ALTER TABLE ONLY public.messages ALTER COLUMN sender_id SET (pg_attver=29412864);
ALTER TABLE ONLY public.messages ALTER COLUMN receiver_id SET (pg_attver=29412864);
ALTER TABLE ONLY public.messages ALTER COLUMN item_id SET (pg_attver=29412864);
ALTER TABLE ONLY public.messages ALTER COLUMN is_cs SET (pg_attver=29412864);
ALTER TABLE ONLY public.messages ALTER COLUMN message SET (pg_attver=29412864);
ALTER TABLE ONLY public.messages ALTER COLUMN is_read SET (pg_attver=29412864);
ALTER TABLE ONLY public.messages ALTER COLUMN created_at SET (pg_attver=29412864);
ALTER TABLE ONLY public.messages ALTER COLUMN updated_at SET (pg_attver=29412864);


ALTER TABLE public.messages OWNER TO neondb_owner;

--
-- Name: messages_id_seq; Type: SEQUENCE; Schema: public; Owner: neondb_owner
--

CREATE SEQUENCE public.messages_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.messages_id_seq OWNER TO neondb_owner;

--
-- Name: messages_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: neondb_owner
--

ALTER SEQUENCE public.messages_id_seq OWNED BY public.messages.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);
ALTER TABLE ONLY public.migrations ALTER COLUMN id SET (pg_attver=28975336);
ALTER TABLE ONLY public.migrations ALTER COLUMN migration SET (pg_attver=28975336);
ALTER TABLE ONLY public.migrations ALTER COLUMN batch SET (pg_attver=28975336);


ALTER TABLE public.migrations OWNER TO neondb_owner;

--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: neondb_owner
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.migrations_id_seq OWNER TO neondb_owner;

--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: neondb_owner
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);
ALTER TABLE ONLY public.password_reset_tokens ALTER COLUMN email SET (pg_attver=29014984);
ALTER TABLE ONLY public.password_reset_tokens ALTER COLUMN token SET (pg_attver=29014984);
ALTER TABLE ONLY public.password_reset_tokens ALTER COLUMN created_at SET (pg_attver=29014984);


ALTER TABLE public.password_reset_tokens OWNER TO neondb_owner;

--
-- Name: sessions; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);
ALTER TABLE ONLY public.sessions ALTER COLUMN id SET (pg_attver=29030192);
ALTER TABLE ONLY public.sessions ALTER COLUMN user_id SET (pg_attver=29030192);
ALTER TABLE ONLY public.sessions ALTER COLUMN ip_address SET (pg_attver=29030192);
ALTER TABLE ONLY public.sessions ALTER COLUMN user_agent SET (pg_attver=29030192);
ALTER TABLE ONLY public.sessions ALTER COLUMN payload SET (pg_attver=29030192);
ALTER TABLE ONLY public.sessions ALTER COLUMN last_activity SET (pg_attver=29030192);


ALTER TABLE public.sessions OWNER TO neondb_owner;

--
-- Name: users; Type: TABLE; Schema: public; Owner: neondb_owner
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    role character varying(255) DEFAULT 'user'::character varying NOT NULL,
    phone character varying(255),
    ktp_name character varying(255),
    ktp_photo character varying(255),
    ktp_selfie character varying(255),
    ktp_status character varying(255) DEFAULT 'belum'::character varying NOT NULL,
    krs_photo character varying(255),
    student_status character varying(255) DEFAULT 'belum'::character varying NOT NULL,
    trust_score integer DEFAULT 100 NOT NULL,
    bank_name character varying(255),
    bank_account_number character varying(255),
    bank_account_name character varying(255)
);
ALTER TABLE ONLY public.users ALTER COLUMN id SET (pg_attver=28992816);
ALTER TABLE ONLY public.users ALTER COLUMN name SET (pg_attver=28992816);
ALTER TABLE ONLY public.users ALTER COLUMN email SET (pg_attver=28992816);
ALTER TABLE ONLY public.users ALTER COLUMN email_verified_at SET (pg_attver=28992816);
ALTER TABLE ONLY public.users ALTER COLUMN password SET (pg_attver=28992816);
ALTER TABLE ONLY public.users ALTER COLUMN remember_token SET (pg_attver=28992816);
ALTER TABLE ONLY public.users ALTER COLUMN created_at SET (pg_attver=28992816);
ALTER TABLE ONLY public.users ALTER COLUMN updated_at SET (pg_attver=28992816);
ALTER TABLE ONLY public.users ALTER COLUMN role SET (pg_attver=29184456);
ALTER TABLE ONLY public.users ALTER COLUMN phone SET (pg_attver=29187024);
ALTER TABLE ONLY public.users ALTER COLUMN ktp_name SET (pg_attver=29187472);
ALTER TABLE ONLY public.users ALTER COLUMN ktp_photo SET (pg_attver=29188360);
ALTER TABLE ONLY public.users ALTER COLUMN ktp_selfie SET (pg_attver=29188808);
ALTER TABLE ONLY public.users ALTER COLUMN ktp_status SET (pg_attver=29189256);
ALTER TABLE ONLY public.users ALTER COLUMN krs_photo SET (pg_attver=29191840);
ALTER TABLE ONLY public.users ALTER COLUMN student_status SET (pg_attver=29192288);
ALTER TABLE ONLY public.users ALTER COLUMN trust_score SET (pg_attver=29194888);
ALTER TABLE ONLY public.users ALTER COLUMN bank_name SET (pg_attver=29405440);
ALTER TABLE ONLY public.users ALTER COLUMN bank_account_number SET (pg_attver=29405888);
ALTER TABLE ONLY public.users ALTER COLUMN bank_account_name SET (pg_attver=29406344);


ALTER TABLE public.users OWNER TO neondb_owner;

--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: neondb_owner
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.users_id_seq OWNER TO neondb_owner;

--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: neondb_owner
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: categories id; Type: DEFAULT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.categories ALTER COLUMN id SET DEFAULT nextval('public.categories_id_seq'::regclass);


--
-- Name: cs_faqs id; Type: DEFAULT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.cs_faqs ALTER COLUMN id SET DEFAULT nextval('public.cs_faqs_id_seq'::regclass);


--
-- Name: events id; Type: DEFAULT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.events ALTER COLUMN id SET DEFAULT nextval('public.events_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: items id; Type: DEFAULT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.items ALTER COLUMN id SET DEFAULT nextval('public.items_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: loans id; Type: DEFAULT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.loans ALTER COLUMN id SET DEFAULT nextval('public.loans_id_seq'::regclass);


--
-- Name: messages id; Type: DEFAULT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.messages ALTER COLUMN id SET DEFAULT nextval('public.messages_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: categories; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.categories (id, name, slug, description, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: cs_faqs; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.cs_faqs (id, category, question, answer, keywords, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: events; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.events (id, name, discount_percent, is_active, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: items; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.items (id, category_id, name, description, image, price_per_day, deposit, status, rent_count, qr_code, is_student_special, created_at, updated_at, user_id, latitude, longitude, stock, promotion_status, promotion_proof, promoted_until) FROM stdin;
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: loans; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.loans (id, user_id, item_id, start_date, end_date, delivery_method, delivery_address, contract_agreed, base_price, discount_amount, deposit_amount, shipping_cost, total_price, dp_amount, fine_amount, status, rejection_reason, photo_before, photo_after, created_at, updated_at, event_id, distance_km, payment_method, payment_proof, quantity) FROM stdin;
\.


--
-- Data for Name: messages; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.messages (id, sender_id, receiver_id, item_id, is_cs, message, is_read, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2026_12_01_091653_add_rentara_fields_to_users_table	1
5	2026_12_01_092037_create_categories_table	1
6	2026_12_01_092102_create_items_table	1
7	2026_12_01_092150_create_loans_table	1
8	2026_12_03_004440_add_user_id_to_items_table	1
9	2026_12_03_050321_create_events_table	1
10	2026_12_03_050409_update_loans_for_revision_table	1
11	2026_12_03_051802_change_distance_km_to_decimal_in_loans_table	1
12	2026_12_03_054516_add_location_to_items_table	1
13	2026_12_13_215547_add_stock_and_quantity_tables	1
14	2026_12_13_215607_add_bank_account_to_users_table	1
15	2026_12_13_215625_create_messages_table	1
16	2026_12_15_030717_create_cs_faqs_table	1
17	2026_12_16_140827_add_promotion_fields_to_items_table	1
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: neondb_owner
--

COPY public.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role, phone, ktp_name, ktp_photo, ktp_selfie, ktp_status, krs_photo, student_status, trust_score, bank_name, bank_account_number, bank_account_name) FROM stdin;
1	Test User	test@example.com	2026-12-17 20:01:48	$2y$12$bKPfbvBJnQrEH89ACOorBOWjze7m3wz47Iy9JVyBXSdXa0T1ciOS.	GafEStwh7l	2026-12-17 20:01:49	2026-12-17 20:01:49	user	\N	\N	\N	\N	belum	\N	belum	100	\N	\N	\N
\.


--
-- Name: categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: neondb_owner
--

SELECT pg_catalog.setval('public.categories_id_seq', 1, false);


--
-- Name: cs_faqs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: neondb_owner
--

SELECT pg_catalog.setval('public.cs_faqs_id_seq', 1, false);


--
-- Name: events_id_seq; Type: SEQUENCE SET; Schema: public; Owner: neondb_owner
--

SELECT pg_catalog.setval('public.events_id_seq', 1, false);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: neondb_owner
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: neondb_owner
--

SELECT pg_catalog.setval('public.items_id_seq', 1, false);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: neondb_owner
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: loans_id_seq; Type: SEQUENCE SET; Schema: public; Owner: neondb_owner
--

SELECT pg_catalog.setval('public.loans_id_seq', 1, false);


--
-- Name: messages_id_seq; Type: SEQUENCE SET; Schema: public; Owner: neondb_owner
--

SELECT pg_catalog.setval('public.messages_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: neondb_owner
--

SELECT pg_catalog.setval('public.migrations_id_seq', 17, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: neondb_owner
--

SELECT pg_catalog.setval('public.users_id_seq', 1, true);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: categories categories_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_pkey PRIMARY KEY (id);


--
-- Name: categories categories_slug_unique; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_slug_unique UNIQUE (slug);


--
-- Name: cs_faqs cs_faqs_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.cs_faqs
    ADD CONSTRAINT cs_faqs_pkey PRIMARY KEY (id);


--
-- Name: events events_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.events
    ADD CONSTRAINT events_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: items items_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.items
    ADD CONSTRAINT items_pkey PRIMARY KEY (id);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: loans loans_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.loans
    ADD CONSTRAINT loans_pkey PRIMARY KEY (id);


--
-- Name: messages messages_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.messages
    ADD CONSTRAINT messages_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: neondb_owner
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: neondb_owner
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: neondb_owner
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: neondb_owner
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: neondb_owner
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: items items_category_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.items
    ADD CONSTRAINT items_category_id_foreign FOREIGN KEY (category_id) REFERENCES public.categories(id) ON DELETE CASCADE;


--
-- Name: items items_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.items
    ADD CONSTRAINT items_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: loans loans_event_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.loans
    ADD CONSTRAINT loans_event_id_foreign FOREIGN KEY (event_id) REFERENCES public.events(id) ON DELETE SET NULL;


--
-- Name: loans loans_item_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.loans
    ADD CONSTRAINT loans_item_id_foreign FOREIGN KEY (item_id) REFERENCES public.items(id) ON DELETE CASCADE;


--
-- Name: loans loans_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.loans
    ADD CONSTRAINT loans_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: messages messages_item_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.messages
    ADD CONSTRAINT messages_item_id_foreign FOREIGN KEY (item_id) REFERENCES public.items(id) ON DELETE SET NULL;


--
-- Name: messages messages_receiver_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.messages
    ADD CONSTRAINT messages_receiver_id_foreign FOREIGN KEY (receiver_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: messages messages_sender_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: neondb_owner
--

ALTER TABLE ONLY public.messages
    ADD CONSTRAINT messages_sender_id_foreign FOREIGN KEY (sender_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: DEFAULT PRIVILEGES FOR SEQUENCES; Type: DEFAULT ACL; Schema: public; Owner: cloud_admin
--

ALTER DEFAULT PRIVILEGES FOR ROLE cloud_admin IN SCHEMA public GRANT ALL ON SEQUENCES TO neon_superuser WITH GRANT OPTION;


--
-- Name: DEFAULT PRIVILEGES FOR TABLES; Type: DEFAULT ACL; Schema: public; Owner: cloud_admin
--

ALTER DEFAULT PRIVILEGES FOR ROLE cloud_admin IN SCHEMA public GRANT SELECT,INSERT,DELETE,TRUNCATE,MAINTAIN,UPDATE ON TABLES TO neon_superuser WITH GRANT OPTION;


--
-- PostgreSQL database dump complete
--

\unrestrict zmUJ28iKHJ2PEzfrpvqQnZvmEI5jqz5Sw6GNUh5jhXBQ48ceJI8nM3cYVdaN7VM

