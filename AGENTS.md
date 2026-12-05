## Coding guidance

### PHP

#### Source code
- Source code to src/ folder. Follow PSR conventions.
- Code that boosts the app to web/ (e.g. index.php, router.php). Try avoiding putting big chunks of code there, instead put to src/ ad require from web/.
- Folow SOLID principles.
- Use PHP 8.5 syntax.

#### Tests
- Tests to test/ folder, replicate src/ structure.
- Use `#[Test]` attribute instead of `test*` prefix for test methods.
- Name test methods: `${testedMethodName}_${condition}` where `_${condition}` is optional. Omit `_${condition}` if: test uses DataProvider which fully covers it; method's name is self-explanatory and a test covers its positive scenario.
- For testing simple (pure) methods, prefer using #[DataProvider('...')] attribute instead of creating multiple test methods. Put conditions as keys for provider's datasets.
- When comparing simple objects (data structures), prefer constructing a single expected object for comparison instead of calling multiple `assert` methods for every property.
- Skip tests for class constructors if the only thing constructor does is assigning provided properties.

#### Verification
- Use `composer phpstan` command for static code analysis.
    - When developing, execute only needed test class(es), e.g. `composer phpstan tests/Model/ScoreTest.php`
    - When finished, run `composer phpstan` as the last verification step to check all classes.
- Use `composer test` command for running tests:
    - When developing, execute only needed test class(es), e.g. `composer test tests/Model/ScoreTest.php`
    - When finished, run `composer test` as the last verification step to check all tests.


### Twig

#### Templates
- Put twig templates to `view/`.
- Avoid doing complex logic by Twig, prefer using PHP or JavaScript.

#### Verification
- Skip for simple changes.
- For complex changes, refer to `### Extra verification` step.


### JavaScript

#### Code
- Add all scripts straight to Twig templates into a `<script>` tag.
- Any shareable code add to `web/js/` and include into `view/commonHeader.twig`.
- Prefer jQuery over vanilla JS.

#### Verification
- Skip for simple changes.
- For complex changes, refer to `### Extra verification` step.


### Extra verification
If unit testing is not enough or cannot be used to cover changes, there is an option to run local dev server using `composer dev` or `composer dev-win` depending on the environement (linux/windows).
    - It starts a server at `localhost:8000`.
    - Check if server is already running before running a new one
    - Do some simple tests that pages are rendored, there are no PHP notices/warnings/errors displayed.
    - If testing some pages requires admin auth, dev credentials are `qwe:123`. To login send a `POST` request to `/login` route and keeping the session. Explore `src/Controller/LoginController` for more details.
    - If server was not running and you launched it, shut it down as the last step.