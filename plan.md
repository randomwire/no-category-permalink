Create a new wordpress plugin called "No Category Permalink" which completely removes the mandatory 'Category Base' from your category permalinks (e.g. 'mysite.com/category/my-category/' to 'mysite.com/my-category/').

The plugin should not require setup or modifying core wordpress files and will not break any links. It will also take care of redirecting your old category links to the new ones.

Additional requirements:
  1. Conflict handling: Don't implement anything specific.                                     
  2. Subcategories: Nested categories should also work without the base (e.g. /category/parent/child/ becomes /parent/child/)                         
  3. Custom taxonomies: Apply only to the built-in "category" taxonomy                                      
  4. Admin notice: No admin notice (auto-flush)

The plugin should follow WordPress best standards whilst keeping the codebase as simple as possible. Ask me any questions you might have about the requirements. Include a changelog.

The plugin author is "David Gilbert" and the website is "https://randomwire.com".